import DatePicker from 'vue2-datepicker';
import 'vue2-datepicker/index.css';
import SingleImageUploader from '../components/SingleImageUploader' 
 
new Vue({
    el: '#editVehicle',
    components: {
        DatePicker,
        SingleImageUploader
    },
    data: {
        data: data,
        error: '',
        is_pdf: data.is_pdf || false,
        vehicle_reference: data.vehicle_reference,
        image: data.image || null,
    },
    mounted() {
        this.data.vehicle_reference = ""
        this.data.image = ''
        this.data.inspection_date = this.data.inspection_date ? moment(this.data.inspection_date).format('DD-MM-YY') : ''
        this.data.inspection_expiry_date = this.data.inspection_expiry_date ? moment(this.data.inspection_expiry_date).format('DD-MM-YY') : ''
        this.data.transportation_date = this.data.transportation_date ? moment(this.data.transportation_date).format('DD-MM-YY') : ''
        this.data.transportation_expiry_date = this.data.transportation_expiry_date ? moment(this.data.transportation_expiry_date).format('DD-MM-YY') : ''
        this.data.semitrailer_calibration_date = this.data.semitrailer_calibration_date ? moment(this.data.semitrailer_calibration_date).format('DD-MM-YY') : ''
        this.data.semitrailer_calibration_expiry_date = this.data.semitrailer_calibration_expiry_date ? moment(this.data.semitrailer_calibration_expiry_date).format('DD-MM-YY') : ''
        
        this.setValueByType()
    },
    methods: {
        disableDate(date) {
            return moment(date).format('YYYY-MM-DD') < moment(new Date()).format('YYYY-MM-DD');
        },
        save() {
            axios.patch(`/vehicles/`+this.data.id, this.data)
            .then(response => {
                if (response.data.success) {
                    window.location.href = '/vehicles';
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
                
            });
        },
     
        submit() {
            this.$validator.validateAll().then((result) => {
                let save = true;
                if(this.inspection_date_error) save = false
                if(this.transportation_date_error) save = false
                if(this.semitrailer_calibration_date_error) save = false
                if (result && save) { // result and save are true
                    this.save();
                } else {
                 //    hideLoading();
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
                        
                        that.data.vehicle_reference = e.target.result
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
        setValueByType() {
            if(this.data.vehicle_type == 'tanker_truck') {
                this.data.semitrailer_model = ''
                this.data.semitrailer_brand = ''
                this.data.semitrailer_plate_number = ''
                this.data.semitrailer_made_year = ''
                this.data.semitrailer_calibration_date = ''
                this.data.semitrailer_calibration_expiry_date = ''
                this.data.semitrailer_vin = ''
            }
        }
    },
    watch: {
        'data.inspection_expiry_date': function() {
            let from_date = moment(this.data.inspection_date, 'DD-MM-YYYY')
            let to_date = moment(this.data.inspection_expiry_date, 'DD-MM-YYYY')
            let count_to_date = from_date.diff(to_date, 'days')

            if(parseInt(count_to_date) * -1 < 0) {
                this.errors.add({
                    field: 'inspection_date_error',
                    msg: 'Vehicle Calibration Inspection Expiry Date cannot smaller than Vehicle Calibration Inspection Date.',
              })
            }else{
                this.errors.remove('inspection_date_error')
            }
        },
        'data.inspection_date': function() {
            let from_date = moment(this.data.inspection_date, 'DD-MM-YYYY')
            let to_date = moment(this.data.inspection_expiry_date, 'DD-MM-YYYY')
            let count_to_date = from_date.diff(to_date, 'days')

            if(parseInt(count_to_date) * -1 < 0) {
                this.errors.add({
                    field: 'inspection_date_error',
                    msg: 'Vehicle Calibration Inspection Expiry Date cannot smaller than Vehicle Calibration Inspection Date.',
              })
            }else{
                this.errors.remove('inspection_date_error')
            }
        },
        'data.transportation_expiry_date': function() {
            let from_date = moment(this.data.transportation_date, 'DD-MM-YYYY')
            let to_date = moment(this.data.transportation_expiry_date, 'DD-MM-YYYY')
            let count_to_date = from_date.diff(to_date, 'days')

            if(parseInt(count_to_date) * -1 < 0 ) {
                this.errors.add({
                    field: 'transportation_date_error',
                    msg: 'Transportation Calibration Expiry Date cannot smaller than Transportation Calibration Date.'
              })
            }else{
                this.errors.remove('transportation_date_error')
            }
        },
        'data.transportation_date': function() {
            let from_date = moment(this.data.transportation_date, 'DD-MM-YYYY')
            let to_date = moment(this.data.transportation_expiry_date, 'DD-MM-YYYY')
            let count_to_date = from_date.diff(to_date, 'days')

            if(parseInt(count_to_date) * -1 < 0 ) {
                this.errors.add({
                    field: 'transportation_date_error',
                    msg: 'Transportation Calibration Expiry Date cannot smaller than Transportation Calibration Date.'
              })
            }else{
                this.errors.remove('transportation_date_error')
            }
        },
        'data.semitrailer_calibration_expiry_date': function() {
            let from_date = moment(this.data.semitrailer_calibration_date, 'DD-MM-YYYY')
            let to_date = moment(this.data.semitrailer_calibration_expiry_date, 'DD-MM-YYYY')
            let count_to_date = from_date.diff(to_date, 'days')

            if(parseInt(count_to_date) * -1 < 0 ) {
                this.errors.add({
                    field: 'semitrailer_calibration_date_error',
                    msg: 'Semitrailer Calibration Expiry Date cannot smaller than Semitrailer Calibration Date.'
              })
            }else{
                this.errors.remove('semitrailer_calibration_date_error')
            }
        },
        'data.semitrailer_calibration_date': function() {
            let from_date = moment(this.data.semitrailer_calibration_date, 'DD-MM-YYYY')
            let to_date = moment(this.data.semitrailer_calibration_expiry_date, 'DD-MM-YYYY')
            let count_to_date = from_date.diff(to_date, 'days')

            if(parseInt(count_to_date) * -1 < 0 ) {
                this.errors.add({
                    field: 'semitrailer_calibration_date_error',
                    msg: 'Semitrailer Calibration Expiry Date cannot smaller than Semitrailer Calibration Date.'
              })
            }else{
                this.errors.remove('semitrailer_calibration_date_error')
            }
        },
        'data.vehicle_type': function() {
            this.errors.clear()

            this.setValueByType()
        },
        'data.schedule_inspection_interval': function(val) {
            this.data.next_schedule_inspection_mile = parseFloat(this.data.mileage) + parseFloat(val)
        },
    }
});
