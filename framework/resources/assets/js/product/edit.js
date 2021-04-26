import SingleImageUploader from '../components/SingleImageUploader'

new Vue({
    el: '#info-tab',
    components: {
        SingleImageUploader
    },
    data: {
        data: data,
        error: '',
        image: data.image || null,
    },
    mounted() {
        this.data.image = ''
    },
    methods: {
        save() {
            axios.post(`/product/update`, this.data)
            .then(response => {
                if (response.data.success) {
                    window.location.href = '/product';
                } else {
                    $.confirm({
                        title: 'Message!',
                        content:  'Oop! Something went wrong.',
                        type: 'orange',
                        typeAnimated: true,
                        buttons: {
                            close: {
                                text: 'Close',
                            },
                        }
                    });
                }
            }).catch(error => {
                showAlertError('Can not update Product');
            });
        },
        submit() {
            this.$validator.validateAll().then((result) => {
                if (result) {
                    this.save();
                } else {
                    //set Window location to top
                    window.scrollTo(0, 0);
                }
            })
        }
    }
});
