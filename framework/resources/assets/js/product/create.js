import SingleImageUploader from '../components/SingleImageUploader'

new Vue({
    el: '#createProduct',
    components: {
        SingleImageUploader
    },
    data: {
        data: {
            name: '',
            price: 0,
            qty: 0,
            reserve_qty: 0,
            description: '',
            image: ''
        },
        error: '',
        image: ''
    },
    methods: {
        save() {
            axios.post(`/product/store`, this.data)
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
                console.log('Can not add Product');
            });
        },
        submit() {
            this.$validator.validateAll().then((result) => {
                let save = true
                if(!this.data.image) {
                    $.confirm({
                        title: 'Message!',
                        content:  'The image field is required.',
                        type: 'orange',
                        typeAnimated: true,
                        buttons: {
                            close: {
                                text: 'Close',
                            },
                        }
                    });

                    save = false
                }
                if (result && save) {
                    this.save();
                } else {
                    //set Window location to top
                    window.scrollTo(0, 0);
                }
            })
        }
    }
});


