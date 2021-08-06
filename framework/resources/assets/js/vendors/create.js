import SingleImageUploader from '../components/SingleImageUploader' 
import MultiImageUploader from '../components/MultiImageUploader';
import MultiFileUploader from '../components/MultiFileUploader';

new Vue({
    el: '#createVendor',
    components: {
        SingleImageUploader,
        MultiFileUploader,
        MultiImageUploader
    },
    data: {
        data: {
            name: '',
            image: '',
            phone_number: '',
            email: '',
            address1: '',
            address2: '',
            website: '',
            description: '',
            images: [],
            documents: [],
        },
        error: '',
        image: '',
        images: [],
        documents: [],
    },
    mounted() {
    },
    methods: {
        save() {    
            axios.post(`/vendors/create`, this.data)
            .then(response => {
                if (response.data.success) {
                    window.location.href = '/vendors';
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
                if(error.response.data.errors) {
                    this.errors.add({
                        field: 'phone_number',
                        msg: error.response.data.errors.phone_number[0]
                    })
                }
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
