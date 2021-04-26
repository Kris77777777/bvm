
new Vue({
    el: '#createStationType',
    data: {
        data: {
            name: '',
            description: ''
        }
    },
    methods: {
        save() {
            axios.post(`/station_type/store`, this.data)
            .then(response => {
                if (response.data.success) {
                    window.location.href = '/station_type';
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
                showAlertError('Can not add station type');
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
    }
});
