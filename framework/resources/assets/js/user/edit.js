import SingleImageUploader from '../components/SingleImageUploader' 
import MultiImageUploader from '../components/MultiImageUploader';
import MultiFileUploader from '../components/MultiFileUploader';
import SingleSelect from '../components/SingleSelect';
import MultipleSelect from '../components/MultipleSelect';

new Vue({
    el: '#editUser',
    components: {
        SingleImageUploader,
        MultiFileUploader,
        MultiImageUploader,
        MultipleSelect,
        SingleSelect
    },
    data: {
        data: data,
        error: '',
        image: data.image,
        documents: data.documents || [],
        images: data.images || [],
        managers: users,
        roles: roles
    },
    mounted() {
        this.data.image = ''
        this.data.images = []
        this.data.documents = []
    },
    methods: {
        save() {
            axios.post(`/users/${this.data.id}`, this.data)
            .then(response => {
                if (response.data.success) {
                    window.location.href = '/users';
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
