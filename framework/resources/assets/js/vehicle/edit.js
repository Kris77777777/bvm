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
        this.data.inspection_date = moment(this.data.inspection_date).format('DD-MM-YYYY')
        this.data.inspection_expiry_date = moment(this.data.inspection_expiry_date).format('DD-MM-YYYY')
        this.data.transportation_date = moment(this.data.transportation_date).format('DD-MM-YYYY')
        this.data.transportation_expiry_date = moment(this.data.transportation_expiry_date).format('DD-MM-YYYY')
    },
    methods: {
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
        'data.maximum_delivery_distance': function(val) {
            this.data.mileage = (!isNaN(val) ? parseFloat(val) : 0 ) * 0.621371 //1km = 0.621371 mile
        },
        'data.vehicle_type': function() {
            this.errors.clear()
        },
        'data.schedule_inspection_interval': function(val) {
            this.data.next_schedule_inspection_mile = parseFloat(this.data.mileage) + parseFloat(val)
        },
    }
});
