createDriver = new Vue({
    el: '#createProduct',
    data: {
        data: {
            product_name: '',
            product_code: '',
            description: '',
            image: '',
        },
    },
    methods: {
        save() {
            axios.post(`/product/store`, this.data
            ).then(response => {
                if (response.data.success) {
                    window.location.href = '/product';
                } else {
                    showAlertError(response.data.message);
                    hideLoading();
                }
            }).catch(error => {
                hideLoading();
                showAlertError('Can not add Driver');
                console.log(error);
            });
        },
        submit() {
            this.$validator.validateAll().then((result) => {
                if(result) {
                    this.save();
                } else {
                    hideLoading();
                    //set Window location to top
                    window.scrollTo(0, 0);
                }
            })
        },
        uploadImage(event) {
            const defaultSize =  $(event.target).data('size');
            const input = event.target;
            if (input.files && input.files[0]) {
                const size= input.files[0].size/1024/1024;
                if (size < defaultSize){
                    const reader = new FileReader();
                    reader.onload = (e) => {
                        this.data.images.push({image: e.target.result, sort: this.data.images.length});
                    };
                    reader.readAsDataURL(input.files[0]);
                }else {
                    $.dialog({
                        title: 'Image Size',
                        content: 'Image size must be less than '+ defaultSize +' MB'
                    });
                }
            }
        },
        removeImage(index) {
            this.data.images.splice(index, 1);
            this.data.images.forEach(function (element, i) {
                element.sort = i
            });
        },
        uploadDocument(event) {
            const defaultSize =  $(event.target).data('size');
            const input = event.target;
            if (input.files && input.files[0]) {
                const file = input.files[0];

                const size= file.size/1024/1024;

                const extension = file.name.substr(file.name.lastIndexOf('.') + 1);

                if (size < defaultSize) {
                    const reader = new FileReader();
                    reader.onload = (e) => {
                        this.data.documents.push({
                            document: e.target.result,
                            file_name: file.name,
                            file_ext: extension,
                            sort: this.data.documents.length
                        });
                    };
                    reader.readAsDataURL(input.files[0]);
                } else {
                    $.dialog({
                        title: 'Document Size',
                        content: 'Document size must be less than '+ defaultSize +' MB'
                    });
                }
            }
        },

        removeDocument(index) {
            this.data.documents.splice(index, 1);

            this.data.documents.forEach(function (element, i) {
                element.sort = i
            });
        },
    },

    created(){
        this.$validator.extend('phone_number', {
            getMessage: field => 'The ' + field + ' field must be phone number.',
            validate: (value) => {
                const p = /^(\s*[0-9]+\s*)+$/;
                return p.test(value);
            }
        });
    }
});
