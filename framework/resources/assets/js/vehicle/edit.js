createRole = new Vue({
    el: '#vehicle_create',
    data: {
        data:vehicles,
    },

    methods: {
        uploadImage(event) {
            let image = event.target.files[0];
            let reader = new FileReader();
            reader.readAsDataURL(image);
            reader.onload = event =>{
                this.data.vehicle_image = event.target.result
            }
        },
        submit() {
            this.data.register_expiry_date=$('#reg_exp_date').val();
            this.data.license_expiry_date=$('#lic_exp_date').val();
            axios.post(url+`/vehicles/store`,this.data
            ).then(res => {
                if(res.data.success) {
                    window.location.href = '/vehicles';
                } else {
                    $.confirm({
                        title: 'Message!',
                        content: 'Can not update vehicle!',
                        type: 'orange',
                        typeAnimated: true,
                        buttons: {
                            close: {
                                text: 'Close',
                            },
                        }
                    });
                }
            }).catch(err => {

                $.confirm({
                    title: 'Message!',
                    content: 'Can not update vehicle!',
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
    }
});
