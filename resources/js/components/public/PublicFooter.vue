<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
const year = new Date().getFullYear();
</script>

<template>
    <footer class="kp-footer">
        <div class="kp-footer__top">
            <div class="kp-footer__identity">
                <span class="kp-footer__brand">Keystone<span>.</span></span>
                <p>BRITISH SCHOOLS</p>
            </div>
            <div class="kp-footer__mission">
                <span>OUR GUIDING PURPOSE</span>
                <p>Nurturing Excellent Children<br />for Society & Heaven.</p>
            </div>
        </div>
        <div class="kp-footer__bottom">
            <span>© {{ year }} Keystone British Schools</span>
            <div class="kp-footer__links">
                <a href="#the-school">The School</a
                ><a href="#admissions">Admissions</a
                ><Link href="/login">Portal login ↗</Link>
            </div>
            <a href="#top" class="kp-footer__back">Back to top ↑</a>
        </div>
    </footer>
</template>
