<script setup>
import { ref, computed, onMounted } from 'vue'
const themes = [
  {id:'cream', label:'کرم'}, {id:'dark',label:'خاکستری تیره'},
  {id:'sky',label:'آبی روشن'}, {id:'navy',label:'آبی کاربنی'}
]
const theme = ref(localStorage.getItem('daravi_theme') || 'cream')
const token = ref(localStorage.getItem('daravi_token') || '')
const email = ref('admin@example.test'), password = ref('ChangeMe-Immediately-123!')
const user = ref(null), dashboard = ref(null), error = ref('')
const section = ref('dashboard')
const parties = ref([]), products = ref([]), invoices = ref([])
const nav = [
  ['dashboard','داشبورد','▦'],['sales','فروش و فاکتورها','▤'],['products','کالا و انبار','▣'],
  ['parties','مشتریان و تأمین‌کنندگان','♙'],['accounting','حسابداری','◫'],
  ['store','فروشگاه اینترنتی','▧'],['reports','گزارش‌ها','▥'],['settings','تنظیمات','⚙']
]
const title = computed(()=>nav.find(x=>x[0]===section.value)?.[1] || 'سامانه')
function setTheme(t){theme.value=t;localStorage.setItem('daravi_theme',t);document.documentElement.dataset.theme=t}
async function request(path, options={}) {
  const res=await fetch('/api'+path,{...options,headers:{'Content-Type':'application/json',...(token.value?{Authorization:'Bearer '+token.value}:{}),...(options.headers||{})}})
  if(!res.ok) throw new Error((await res.json()).message || 'خطا در ارتباط با سرور')
  return res.status===204?null:res.json()
}
async function login(){
  error.value=''
  try { const r=await request('/login',{method:'POST',body:JSON.stringify({email:email.value,password:password.value})}); token.value=r.token;localStorage.setItem('daravi_token',r.token);user.value=r.user;await load() }
  catch(e){error.value=e.message}
}
async function load(){
  try { dashboard.value=await request('/dashboard'); parties.value=(await request('/parties')).data; products.value=(await request('/products')).data; invoices.value=(await request('/invoices')).data; user.value=await request('/me') }
  catch(e){ if(e.message.includes('Unauthenticated')) logout(); else error.value=e.message }
}
async function logout(){try{await request('/logout',{method:'POST'})}catch{} token.value='';localStorage.removeItem('daravi_token');user.value=null}
function money(v){return new Intl.NumberFormat('fa-IR').format(Number(v||0))+' ریال'}
onMounted(()=>{setTheme(theme.value);if(token.value)load();if('serviceWorker' in navigator)navigator.serviceWorker.register('/sw.js')})
</script>

<template>
<div class="shell" :data-theme="theme">
  <aside class="sidebar">
    <div class="brand"><div class="brand-mark">D</div><div><b>DARAVI</b><small>WEB ACCOUNTING</small></div></div>
    <div class="side-caption">فضای کاری</div>
    <button v-for="n in nav" :key="n[0]" @click="section=n[0]" :class="{active:section===n[0]}" class="nav-item"><span class="nav-icon">{{n[2]}}</span>{{n[1]}}</button>
    <div class="sidebar-bottom"><span class="status-dot"></span> نسخه آزمایشی 0.1.0</div>
  </aside>
  <main class="main">
    <header class="topbar"><div><small>سامانه یکپارچه مدیریت مالی</small><h1>{{title}}</h1></div><div class="top-actions">
      <select :value="theme" @change="setTheme($event.target.value)" aria-label="انتخاب پوسته"><option v-for="t in themes" :value="t.id">{{t.label}}</option></select>
      <span class="user-chip">{{user?.name || 'کاربر'}}</span><button class="outline" @click="logout">خروج</button>
    </div></header>
    <div v-if="!token" class="login-wrap"><section class="login-card"><div class="brand-mark large">D</div><h2>ورود به حسابداری دراوی</h2><p>برای ورود به محیط آزمایشی اطلاعات کاربری را وارد کنید.</p><form @submit.prevent="login"><label>ایمیل</label><input v-model="email" type="email" required><label>رمز عبور</label><input v-model="password" type="password" required><button class="primary wide">ورود به سامانه</button></form><p v-if="error" class="error">{{error}}</p></section></div>
    <template v-else>
      <div v-if="error" class="alert">{{error}}</div>
      <section v-if="section==='dashboard'">
        <div class="welcome"><div><h2>خوش آمدید، {{user?.name}}</h2><p>نمای کلی وضعیت کسب‌وکار در نسخه آزمایشی</p></div><span class="date-pill">تقویم سامانه: شمسی</span></div>
        <div class="stats">
          <article class="stat"><span>فروش ثبت‌شده</span><strong>{{money(dashboard?.sales_total)}}</strong><small>اسناد قطعی فروش</small></article>
          <article class="stat"><span>تعداد فاکتورها</span><strong>{{money(dashboard?.invoice_count)}}</strong><small>خرید و فروش</small></article>
          <article class="stat"><span>کالاها</span><strong>{{money(dashboard?.product_count)}}</strong><small>اقلام تعریف‌شده</small></article>
          <article class="stat"><span>اشخاص</span><strong>{{money(dashboard?.party_count)}}</strong><small>مشتری و تأمین‌کننده</small></article>
        </div>
        <div class="panel"><div class="panel-head"><h3>آخرین فاکتورها</h3><button class="outline" @click="section='sales'">مشاهده همه</button></div><table><thead><tr><th>شماره</th><th>طرف حساب</th><th>نوع</th><th>مبلغ کل</th><th>وضعیت</th></tr></thead><tbody><tr v-for="i in (dashboard?.recent_invoices||[])" :key="i.id"><td>{{i.number}}</td><td>{{i.party?.name||'مشتری عمومی'}}</td><td>{{i.type}}</td><td>{{money(i.grand_total)}}</td><td><span class="pill">ثبت‌شده</span></td></tr><tr v-if="!dashboard?.recent_invoices?.length"><td colspan="5" class="empty">هنوز فاکتوری ثبت نشده است.</td></tr></tbody></table></div>
      </section>
      <section v-else-if="section==='products'" class="panel"><h3>کالاها و موجودی انبار</h3><table><thead><tr><th>کد کالا</th><th>نام کالا</th><th>واحد</th><th>قیمت فروش</th><th>موجودی</th></tr></thead><tbody><tr v-for="p in products" :key="p.id"><td>{{p.sku}}</td><td>{{p.name}}</td><td>{{p.unit}}</td><td>{{money(p.sale_price)}}</td><td>{{p.stock_quantity}}</td></tr><tr v-if="!products.length"><td colspan="5" class="empty">کالایی ثبت نشده است.</td></tr></tbody></table></section>
      <section v-else-if="section==='parties'" class="panel"><h3>مشتریان و تأمین‌کنندگان</h3><table><thead><tr><th>نام</th><th>نوع</th><th>تلفن</th><th>سقف اعتبار</th><th>وضعیت</th></tr></thead><tbody><tr v-for="p in parties" :key="p.id"><td>{{p.name}}</td><td>{{p.type}}</td><td>{{p.phone}}</td><td>{{money(p.credit_limit)}}</td><td>{{p.is_active?'فعال':'غیرفعال'}}</td></tr><tr v-if="!parties.length"><td colspan="5" class="empty">شخصی ثبت نشده است.</td></tr></tbody></table></section>
      <section v-else-if="section==='sales'" class="panel"><h3>فاکتورها</h3><p class="muted">ثبت فاکتور از طریق API در این نسخه فعال است. رابط ثبت فاکتور و گردش تأیید در گام توسعه بعدی تکمیل می‌شود.</p><table><thead><tr><th>شماره</th><th>نوع</th><th>مبلغ</th><th>وضعیت</th></tr></thead><tbody><tr v-for="i in invoices" :key="i.id"><td>{{i.number}}</td><td>{{i.type}}</td><td>{{money(i.grand_total)}}</td><td>{{i.status}}</td></tr></tbody></table></section>
      <section v-else class="module-placeholder"><div class="placeholder-icon">✦</div><h2>{{title}}</h2><p>زیرساخت و جایگاه این ماژول در معماری نسخه آزمایشی پیش‌بینی شده است. امکانات عملیاتی کامل آن در چرخه توسعه بعدی تکمیل می‌شود.</p><span class="pill">ماژول در حال توسعه</span></section>
    </template>
    <footer> DARAVI WEB ACCOUNTING <span>نسخه آزمایشی · 0.1.0</span></footer>
  </main>
</div>
</template>
