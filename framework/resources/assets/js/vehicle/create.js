import DatePicker from 'vue2-datepicker';
import 'vue2-datepicker/index.css';
import SingleImageUploader from '../components/SingleImageUploader' 
 
 new Vue({
    el: '#createVehicle',
    components: {
        DatePicker,
        SingleImageUploader
    },
    data: {
        data:{
            brand: '',
            vehicle_type: '',
            model: '',
            vehicle_made_year: '',
            vehicle_registration_id: '',
            frame_number: '',
            engine_number: '',
            vehicle_weight: '',
            gross_weight: '',
            inspection_date: '',
            inspection_expiry_date: '',
            plate_number: '',
            maximum_delivery_distance: '',
            transportation_date: '',
            transportation_expiry_date: '',
            road_tax_payment_date: '',
            fuel_transport_vehicle_id: '',
            fuel_vehicle_transport_issue_date: '',
            pump_built_in: 1,
            service_status: 'active',
            fuel_consumption_rate: '',
            mileage: '',
            insurance_policy_issue_date: '',
            schedule_inspection_interval: '',
            next_schedule_inspection_mile: '',
            semitrailer_model: '',
            semitrailer_brand: '',
            semitrailer_plate_number: '',
            semitrailer_made_year: '',
            semitrailer_calibration_date: '',
            semitrailer_vin: '',
            image: ''
        },
        error: '',
        image: ''
    },
    methods: {
        save() {
            axios.post(`/vehicles`, this.data)
            .then(response => {
                if (response.data.success) {
                    window.location.href = '/vehicles';
                } else {
                   $.confirm({
                     title: 'Message!',
                     content:  response.data.message,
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
                $.confirm({
                    title: 'Message!',
                    content:  'Cannot create vehicle.',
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
    },

    watch: {
        'data.inspection_expiry_date': function(val) {
            if(val < this.data.inspection_date) {
                this.errors.add({
                    field: 'inspection_date_error',
                    msg: 'Vehicle Calibration Inspection Expiry Date cannot smaller than Vehicle Calibration Inspection Date.'
              })
            }
        },
        'data.transportation_expiry_date': function(val) {
            if(val < this.data.transportation_date) {
                this.errors.add({
                    field: 'transportation_date_error',
                    msg: 'Transportation Calibration Expiry Date cannot smaller than Transportation Calibration Date.'
              })
            }
        },
        'data.maximum_delivery_distance': function(val) {
            this.data.mileage = (!isNaN(val) ? parseFloat(val) : 0 ) * 0.621371
        },
        'data.vehicle_type': function() {
            this.errors.clear()
        }
    }
    });
