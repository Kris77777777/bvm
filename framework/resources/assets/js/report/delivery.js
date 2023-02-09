import DatePicker from 'vue2-datepicker';
import 'vue2-datepicker/index.css';

new Vue({
    el: '#multi_period',
    components: {
        DatePicker
    },
    data: {
        from_date: query_string.from_date || '',
        to_date: query_string.to_date || '',
        status: query_string.status || ' ',
        dateTimeFormat: 'YYYY-MM-DD',
        query_string: query_string,
    },
    mounted() {
    },
    methods: {
        filter() {
            if (this.from_date) {
                var from_date = moment(this.from_date).format(this.dateTimeFormat);
            }

            if (this.to_date) {
                var to_date = moment(this.to_date).format(this.dateTimeFormat);
            }

            var url = window.location.href;
            url = this.updateQueryStringParameter(url, 'from_date', from_date ? from_date : '');
            url = this.updateQueryStringParameter(url, 'to_date', to_date ? to_date : '');
            url = this.updateQueryStringParameter(url, 'status', this.status || '');

            window.location.href = url
        },

        export_excel() {
            if (this.from_date) {
                var from_date = moment(this.from_date).format(this.dateTimeFormat);
            }

            if (this.to_date) {
                var to_date = moment(this.to_date).format(this.dateTimeFormat);
            }

            var url = window.location.href;
            url = this.updateQueryStringParameter(url, 'from_date', from_date ? from_date : '');
            url = this.updateQueryStringParameter(url, 'to_date', to_date ? to_date : '');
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