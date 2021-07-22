
new Vue({
    el: '#dashboard',
    data: {
        period: query_string.period || '',
        query_string: query_string,
    },
    mounted() {
    },
    methods: {
        filter(period = null) {
            console.log('period', period)
            var url = window.location.href;
            url = this.updateQueryStringParameter(url, 'period', period || '');

            window.location.href = url
            console.log("url", window.location.href)
        },

        clear() {
            var url = window.location.href;
            url = this.updateQueryStringParameter(url, 'period', '');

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