import DatePicker from 'vue2-datepicker';
import 'vue2-datepicker/index.css';

new Vue({
    el: '#customer_contract_report',
    components: {
        DatePicker
    },
    data: {
        run_date: query_string.run_date || '',
        dateTimeFormat: 'YYYY-MM-DD',
        query_string: query_string,
    },
    mounted() {
    },
    methods: {
        filter() {
            if (this.run_date) {
                var run_date = moment(this.run_date).format(this.dateTimeFormat);
            }

            var url = window.location.href;
            url = this.updateQueryStringParameter(url, 'run_date', run_date ? run_date : '');

            window.location.href = url
        },

        export_excel() {
            if (this.run_date) {
                var run_date = moment(this.run_date).format(this.dateTimeFormat);
            }

            var url = window.location.href;
            url = this.updateQueryStringParameter(url, 'run_date', run_date ? run_date : '');
            url = this.updateQueryStringParameter(url, 'export', true);

            window.location.href = url
        },

        updateQueryStringParameter(uri, key, value) {
            var re = new RegExp("([?&])" + key + "=.*?(&|$)", "i");
            var separator = uri.indexOf('?') !== -1 ? "&" : "?";
            if (uri.match(re)) {
                return uri.replace(re, '$1' + key + "=" + value + '$2');
            }
            else {
                return uri + separator + key + "=" + value;
            }
        }
    },
    watch: {

    }
})