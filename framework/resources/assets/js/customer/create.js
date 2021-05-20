import DatePicker from 'vue2-datepicker';
import 'vue2-datepicker/index.css';
import SingleImageUploader from '../components/SingleImageUploader'
import SingleSelect from '../components/SingleSelect'

new Vue({
    el : '#createCustomer',
    components: {
        DatePicker,
        SingleImageUploader,
        SingleSelect
    },
    data: {
        data: {
            customer_type: '',
            customer_no: '',
            customer_category_id: '',
            first_name: '',
            last_name: '',    
            entity_name: '', 
            email: '',        
            phone_number: '',       
            id_issued_date: '',   
            id_expiry_date: '',  
            id_number: '',
            id_type: '',
            credit_term: '',
            credit_limit: '',     
            gender: '',
            contract_number: '',    
            contract_expriy_date: '',
            billing_address: '',
            province_id: '',
            district_id: '',
            commune_id: '',
            village_id: '',
            st_house_number: '',
            represent_legal_id_date: '',
            represent_legal_id_expiry_date: '',
            represent_legal_id_number: '',
            represent_legal_id_type: '',
            representative_full_name: '',
            patent_number: '',
            registration_number: '',
            wholesaler_id: '',
            wholesaler_name: '',
            customer_location_code: '',
            customer_reference: '',
            image: '',
            phone_numbers: [],
            emails: [],
            is_approve: false,
        },
        error: '',
        image: '',
        is_pdf: '',
        id_date_error: '',
        customer_reference: '',
        categories: categories,
        provinces: provinces,
        districts: [],
        communes: [], 
        villages: [],
        last_customer_no: last_customer_no,
        wholesalers: wholesalers
    },
    mounted() {
        this.data.customer_no = this.generateNumber(last_customer_no ? last_customer_no.customer_no : '')
        this.addPhoneNumber()
        this.addEmail()
    },
    methods: {
        disableDate(date) {
            return moment(date).format('YYYY-MM-DD') < moment(new Date()).format('YYYY-MM-DD');
        },

        save() {
        axios.post(`/customers`, this.data)
        .then(response => {
            if (response.data.success) {
                window.location.href = '/customers';
            } else {
                $.confirm({
                    title: 'Message!',
                    content: 'Oop! Something went wrong.',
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
            if(this.id_date_error) save = false
            if (result && save) { // result and save are true
                this.save();
            } else {
                //set Window location to top
                window.scrollTo(0, 0);
            }

        })
    },
        getDistrict(){
            let result_districts = districts.filter(x=>x.province_id == this.data.province_id);
            this.districts = result_districts;
            this.data.district_id = '';
            this.data.commune_id = '';
            this.data.village_id = '';
            this.getCommune();

            let pro = this.provinces.find(x=>x.id == this.data.province_id);
            this.data.province_code=pro.code
        },

        getCommune(){
            let result_communes = communes.filter(x=>x.district_id == this.data.district_id);
            this.communes = result_communes;
            this.data.commune_id = '';
            this.data.village_id = '';
            this.getVillage();
        },

        getVillage(){
            let result_villages = villages.filter(x=>x.commune_id == this.data.commune_id);
            this.villages = result_villages
            this.setBillingAddress()
        },
        generateNumber(customer_no) {
            let num_generated;
            var customer_number = customer_no.replace ( /[^\d.]/g, '' ); // ex: 0000001
            var num = parseInt(customer_number);
            var new_value = num+1;
            if(!customer_no) {
                num_generated = '0000001'
            }else{
                num_generated = customer_no.replace ( new RegExp(num), new_value ); 
            }

            return num_generated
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
                        
                        that.data.customer_reference = e.target.result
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
        addEmail() {
            this.data.emails.push({
                'additional_value': '',
                'type': 'email'
            })
        },
        removeEmail(index) {
            this.$delete(this.data.emails, index)
        },
        setBillingAddress() {
            let st_house_number = this.data.st_house_number ? this.data.st_house_number + ', ' : ''
            let province = this.data.province_id ? provinces.filter(x=>x.id == this.data.province_id)[0].name + ' Province' : ''
            let district = this.data.district_id ? districts.filter(x=>x.id == this.data.district_id)[0].name + ' District, ' : ''
            let commune = this.data.commune_id ? communes.filter(x=>x.id == this.data.commune_id)[0].name + ' Commune, ' : ''
            let village = this.data.village_id ? villages.filter(x=>x.id == this.data.village_id)[0].name + ' Village, ' : ''

            this.data.billing_address = st_house_number + village + commune + district + province
        },
        getWholesalerName() {
            let wholesaler = wholesalers.filter(x=>x.id == this.data.wholesaler_id);
            this.data.wholesaler_name = wholesaler[0].name || ''
        },
        setValueSpecificType(){
            if(this.data.customer_type == 'individual_customer') {
                this.data.gender = 'male'
                this.data.registration_number = ''
                this.data.patent_number = ''
                this.data.represent_legal_id_type = ''
                this.data.represent_legal_id_number = ''
                this.data.represent_legal_id_date = ''
                this.data.represent_legal_id_expiry_date = ''
                this.data.entity_name = ''
                this.data.representative_full_name = ''
            }

            if(this.data.customer_type == 'entity_customer') {
                this.data.first_name = ''
                this.data.last_name = ''
                this.data.id_type = ''
                this.data.id_number = ''
                this.data.id_issued_date = ''
                this.data.id_expiry_date = ''
            }
        }
    },
    watch: {
        'data.customer_type': function(val) {
            this.errors.clear()

            this.setValueSpecificType()
        },
        'data.id_expiry_date': function() {
            let from_date = moment(this.data.id_issued_date, 'DD-MM-YY')
            let to_date = moment(this.data.id_expiry_date, 'DD-MM-YY')
            let count_to_date = from_date.diff(to_date, 'days')

            if(parseInt(count_to_date) * -1 < 0) {
                this.id_date_error = 'ID Expiry Date cannot smaller than ID Issue Date.'
            }else{
                this.id_date_error = ''
            }
        },

        'data.id_issued_date': function() {
            let from_date = moment(this.data.id_issued_date, 'DD-MM-YY')
            let to_date = moment(this.data.id_expiry_date, 'DD-MM-YY')
            let count_to_date = from_date.diff(to_date, 'days')

            if(parseInt(count_to_date) * -1 < 0) {
                this.id_date_error = 'ID Expiry Date cannot smaller than ID Issue Date.'
            }else{
                this.id_date_error = ''
            }
        },
        'data.customer_category_id': function() {
            if(this.data.customer_category_id == 1) {
                this.data.wholesaler_id = ''
                this.data.wholesaler_name = ''
                this.data.customer_location_code = ''
            }
        }
    },
});