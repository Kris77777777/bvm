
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
            var url = window.location.href;
            url = this.updateQueryStringParameter(url, 'period', period || '');

            window.location.href = url
        },

        clear() {
            var url = window.location.href;
            url = this.updateQueryStringParameter(url, 'period', '');

            window.location.href = url
        },
        updateQueryStringParameter(uri, key, value) {
            var re = new RegExp("([?&])" + key + "=.*?(&|#|$)", "i");
            if (uri.match(re)) {
              return uri.replace(re, '$1' + key + "=" + value + '$2');
            } else {
                var hash =  '';
                if( uri.indexOf('#') !== -1 ){
                    hash = uri.replace(/.*#/, '#');
                    uri = uri.replace(/#.*/, '');
                }
                var separator = uri.indexOf('?') !== -1 ? "&" : "?";    
                return uri + separator + key + "=" + value + hash;
            }
        }
    },
    watch: {
    }
})