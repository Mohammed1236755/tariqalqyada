import { defineConfig } from "vite";
import laravel from "laravel-vite-plugin";
import vue from "@vitejs/plugin-vue";
import path from 'path';

export default defineConfig({
    plugins: [
        vue({
            template: {
                transformAssetUrls: {
                    base: null,
                    includeAbsolute: false,
                },
            },
        }),
        laravel({
            input: [
                'resources/js/app.js',
                'resources/css/Admin/app.css'
            ],
            refresh: [
                "./Modules/**/*.{html,js,jsx,ts,tsx,vue,css,scss}",
                "./resources/**/*.{php,html,js,jsx,ts,tsx,vue,css,scss}",
            ],
            // input: ["resources/js/app.js","resources/js/app.css",'resources/js/bootstrap.js'],
            // refresh: false,
        }),
    ],
    resolve: {
        alias: {
            vue: "vue/dist/vue.esm-bundler.js",
            '@': path.resolve(__dirname, './resources/js'),
            '@@': '/Modules',

            $: 'jquery',
            jQuery: 'jquery',
        },
    },
});
