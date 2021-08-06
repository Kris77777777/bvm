import SingleImageUploader from '../components/SingleImageUploader' 
import MultiImageUploader from '../components/MultiImageUploader';
import MultiFileUploader from '../components/MultiFileUploader';
import SingleSelect from '../components/SingleSelect';
import MultipleSelect from '../components/MultipleSelect';

new Vue({
    el: '#createUser',
    components: {
        SingleImageUploader,
        MultiFileUploader,
        MultiImageUploader,
        MultipleSelect,
        SingleSelect
    },
    data: {
        data: {
            first_name: '',
            last_name: '',
            image: '',
            password : '',
            confirm_password: '',
            email: '',
            role_ids: [],
            manager_id: '',
            images: [],
            documents: [],
        },
        error: '',
        image: '',
        images: [],
        documents: [],
        managers: users,
        roles: roles
    },
    mounted() {
    },
    methods: {
        save() {    
            axios.post(`/users`, this.data)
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
                        field: 'email',
                        msg: error.response.data.errors.email[0]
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
