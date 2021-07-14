import SingleImageUploader from '../components/SingleImageUploader' 

new Vue({
    el: '#settings',
    components: {
        SingleImageUploader
    },
    data: {
        data: {
            logo: '',
            company_name: data.company_name || '',
            email: data.email || '',
            billing_address: data.billing_address || '',
            favicon: ''
        },
        logo: data.logo || '',
        favicon: data.favicon || '',
        error: ''
    },
    mounted() {

    },
    methods: {
        save() {
            axios.post(`/settings/store`, this.data)
            .then(response => {
                if (response.data.success) {
                    window.location.href = '/settings';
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
                $.confirm({
                    title: 'Message!',
                    content:  'Cannot update setting!',
                    type: 'orange',
                    typeAnimated: true,
                    buttons: {
                        close: {
                            text: 'Close',
                        },
                    }
                });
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
        },
    },
    watch: {
    }
})