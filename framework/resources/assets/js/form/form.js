new Vue({
    el: '#form',

    methods: {
        validateBeforeSubmit(e) {
            e.preventDefault();
            this.$validator.validateAll().then((result) => {
                // Data is valid, so we can submit the form.
                if (result) {
                    this.$refs.form.submit()
                }
            }).catch(() => {
                return false
            });
        },
    }
});
