<script setup>
import { useRoute } from 'vue-router';

const route = useRoute();
</script>

<template>
    <div class="content-card">
        <h2>{{ route.meta.title }}</h2>
        <p>صفحه اولیه این ماژول ایجاد شده است. امکانات عملیاتی آن در مراحل بعد توسعه داده می‌شود.</p>
    </div>
</template>
