import DatePicker from 'vue2-datepicker';
import 'vue2-datepicker/index.css';
import SingleImageUploader from '../components/SingleImageUploader'
import SingleSelect from '../components/SingleSelect';
import MultiImageUploader from '../components/MultiImageUploader';
import MultiFileUploader from '../components/MultiFileUploader';

new Vue({
    el:'#createDriver',
    components: {
        DatePicker,
        SingleImageUploader,
        SingleSelect,
        MultiImageUploader,
        MultiFileUploader
    },
    data:{
       data:{
            first_name : '',
            last_name : '',
            vehicle_id : '',
            phone_number : '',
            license_number : '',
            license_type : '',
            license_issue_date : '',
            license_expiry_date : '',
            password : '',
            confirm_password: '',
            gender : 'male',
            status: '1',
            image: '',
            reference: '',
            phone_numbers: [],
            images: [],
            documents: []
        },
        error: '',
        image: '',
        is_pdf: '',
        reference: '',
        types: types,
        vehicles: vehicles,
        images: [],
        documents: []
    },
    mounted() {
        this.addPhoneNumber()
    },
    methods: {
        disableDate(date) {
            return moment(date).format('YYYY-MM-DD') < moment(new Date()).format('YYYY-MM-DD');
        },
        save() {
            var that = this
            axios.post(`/drivers`, this.data)
            .then(response => {
                if (response.data.success) {
                    window.location.href = '/drivers';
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
                let that = this
                var errors = error.response.data.errors
                if(errors) {
                    for(let key in errors) {
                        that.errors.add({
                            field: key,
                            msg: errors[key][0]
                        })
                    }
                }
            });
        },
     
        submit() {
            this.$validator.validateAll().then((result) => {
                let save = true;
                if(this.errors.length > 0) save = false
                if (result && save) { // result and save are true
                    this.save();
                } else {
                    //set Window location to top
                    window.scrollTo(0, 0);
                }
     
            })
        },
        uploadImage(event) {
            var input = event.target;
            if (input.files && input.files[0]) {
                const size = input.files[0].size / 1024 / 1024
                if(size < 2) {
                    let that = this
                    var reader = new FileReader()
                    reader.onload = (e) => {
                        const type = e.target.result.split(';')[0].split('/')[1];
                        if(type == 'pdf') {
                            that.is_pdf = true
                        }else {
                            that.is_pdf = false
                        }
                        
                        that.data.reference = e.target.result
                    }

                    reader.readAsDataURL(input.files[0]);
                }else {
                    $.confirm({
                        title: 'Message!',
                        content:  'File size cannot greater than 2 MB.',
                        type: 'orange',
                        typeAnimated: true,
                        buttons: {
                            close: {
                                text: 'Close',
                            },
                        }
                    });
                }
                
            }
        },
        addPhoneNumber() {
            this.data.phone_numbers.push({
                'additional_value': '',
                'type': 'phone'
            })
        },
        removePhoneNumber(index) {
            this.$delete(this.data.phone_numbers, index)
        },
    },
    watch: {
        'data.license_expiry_date': function() {
            let from_date = moment(this.data.license_issue_date, 'DD-MM-YYYY')
            let to_date = moment(this.data.license_expiry_date, 'DD-MM-YYYY')
            let count_to_date = from_date.diff(to_date, 'days')

            if(parseInt(count_to_date) * -1 < 0) {
                this.errors.add({
                    field: 'license_date_error',
                    msg: 'License Expiry Date cannot smaller than License Issue Date.',
              })
            }else{
                this.errors.remove('license_date_error')
            }
        },
        'data.license_issue_date': function() {
            let from_date = moment(this.data.license_issue_date, 'DD-MM-YYYY')
            let to_date = moment(this.data.license_expiry_date, 'DD-MM-YYYY')
            let count_to_date = from_date.diff(to_date, 'days')

            if(parseInt(count_to_date) * -1 < 0) {
                this.errors.add({
                    field: 'license_date_error',
                    msg: 'License Expiry Date cannot smaller than License Issue Date.',
              })
            }else{
                this.errors.remove('license_date_error')
            }
        },
    }
})