import SingleSelect from '../components/SingleSelect'

new Vue({
    el: '#role_report',
    components: {
        SingleSelect
    },
    data: {
        role_id: query_string.role_id || '',
        query_string: query_string,
        roles: roles
    },
    mounted() {
    },
    methods: {
        filter() {
            var url = window.location.href;
            url = this.updateQueryStringParameter(url, 'role_id', this.role_id ? this.role_id : '');

            window.location.href = url
        },

        export_excel() {
            var url = window.location.href;
            url = this.updateQueryStringParameter(url, 'role_id', this.role_id ? this.role_id : '');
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