

import $ from 'jquery';
import moment from 'moment';
import ApexCharts from 'apexcharts'
import ClipboardJS from 'clipboard'

window.$ = $;
window.jQuery = $;
window.moment = moment;


window.ApexCharts = ApexCharts;
window.ClipboardJS = ClipboardJS;

// moment(); // <-- select2 must be called


// Import Spectrum Colorpicker and its CSS
import 'spectrum-colorpicker';
import 'spectrum-colorpicker/spectrum.css';

// import daterangepicker from 'daterangepicker'
// window.daterangepicker = daterangepicker;
// import 'daterangepicker';


import tippy from 'tippy.js';
import 'tippy.js/dist/tippy.css';

window.tippy = tippy;


import select2 from 'select2';

select2(); // <-- select2 must be called
