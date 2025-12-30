import './bootstrap';
import { createApp } from 'vue';
import ReportComponent from './components/ReportComponent.vue';
import ApiChart from "@/components/shared/ApiChart.vue";



const app = createApp();
app.component('my-component', ReportComponent); // Register using kebab-case
app.component('api-chart', ApiChart); // Register using kebab-case

const currentLang = document.documentElement.lang || 'ar';

// تحميل الترجمات من API
axios.get('/api/translations').then(response => {
    app.config.globalProperties.$t = (key) => {
        const translations = JSON.parse(response.data.translations);

        if(currentLang == 'ar'){

            return translations[key] || key;
        }else{
            return key;
        }
    };
    app.mount('#vue-app');

});



