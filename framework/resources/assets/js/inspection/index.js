import DatePicker from 'vue2-datepicker';
import 'vue2-datepicker/index.css';

new Vue({
    el: '#inspection',
    components: {
        DatePicker
    },
    data: {
        daterange: [],
        type: query_string.type || ' ',
        dateTimeFormat: 'YYYY-MM-DD',
        query_string: query_string,
    },
    mounted() {
        this.daterange = [query_string.from_date || '', query_string.to_date || '']
    },
    methods: {
        filter() {

            if (this.daterange[0]) {
                var from_date = moment(this.daterange[0]).format(this.dateTimeFormat);
            }

            if (this.daterange[1]) {
                var to_date = moment(this.daterange[1]).format(this.dateTimeFormat);
            }

            var url = window.location.href;
            url = this.updateQueryStringParameter(url, 'from_date', from_date ? from_date : '');
            url = this.updateQueryStringParameter(url, 'to_date', to_date ? to_date : '');
            url = this.updateQueryStringParameter(url, 'type', this.type || '');

            window.location.href = url
        },

        exportExcel() {

            if (this.daterange[0]) {
                var from_date = moment(this.daterange[0]).format(this.dateTimeFormat);
            }

            if (this.daterange[1]) {
                var to_date = moment(this.daterange[1]).format(this.dateTimeFormat);
            }

            var url = window.location.href;
            url = this.updateQueryStringParameter(url, 'from_date', from_date ? from_date : '');
            url = this.updateQueryStringParameter(url, 'to_date', to_date ? to_date : '');
            url = this.updateQueryStringParameter(url, 'type', this.type || '');

            window.location.href = url
        },

        clear() {
            var url = window.location.href;
            url = this.updateQueryStringParameter(url, 'from_date', '');
            url = this.updateQueryStringParameter(url, 'to_date', '');
            url = this.updateQueryStringParameter(url, 'type', '');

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
        'daterange'(val) {
            this.daterange.from_date = moment(val[0]).format('YYYY-MM-DD')
            this.daterange.to_date = moment(val[1]).format('YYYY-MM-DD')
        },
    }
})