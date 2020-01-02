createDriver = new Vue({
    el: '#creatProduct',
    data: {
        product: {
            product_name: '',
            product_code: '',
            description: '',
            image: '',
        },
    },
    methods: {
        save() {
            axios.post(`/product/store`, this.product
            ).then(response => {
                if (response.data.success) {
                    window.location.href = '/product';
                } else {
                    //showAlertError(response.data.message);
                    // hideLoading();
                }
            }).catch(error => {
                // hideLoading();
                //showAlertError('Can not add Product');
                console.log(error);
            });
        },
        submit() {
            alert('test');
            this.$validator.validateAll().then((result) => {
                if (result) {
                    this.save();
                } else {
                    // hideLoading();
                    //set Window location to top
                    window.scrollTo(0, 0);
                }
            })
        },
        onImageChange(event){
            let image = event.target.files[0];
            this.image = event.target.files[0];
            let reader = new FileReader();
            reader.readAsDataURL(image);
            reader.onload = event =>{
                this.data.image = event.target.result
                // this.data.image = event.target.result
            }
        },
    }
});


