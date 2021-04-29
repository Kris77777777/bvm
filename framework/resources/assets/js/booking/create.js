import DatePicker from 'vue2-datepicker';
import 'vue2-datepicker/index.css';

new Vue({
    el: '#createBooking',
    components: {
        DatePicker
    },
    data: {
        data: {
            booking_date: '',
            plate_number: '',
            allowance_city_detour: '',
            secondary_driver_name: '',
            extra_mission_allowance: '',
            specific_offloading_time: '',
            specific_contact_number: '',
            booking_stations: []
        },
        locations: '',
        products: products,
        compartments: compartments,
        customer_id:'',
        expected_at:'',
        description:'',
        product_compartments:[],
        temp_product_compartment:{},
        stations: stations,
        is_confirm: true
    },

    methods: {
        disableDate(date) {
            return date < new Date();
        },
        getLocation: function () {
            while(this.product_compartments.length) {
                this.removeCompartment(0);
            }

            axios
                .get(url + '/customers/location/list_by_customer?customer_id=' + this.customer_id)
                .then(response => {
                    if (response.data.success) {
                        this.locations = response.data.data;
                        const location_select2 =  $('.location-select2');
                        location_select2.val(null).trigger('change');
                        this.resetSelect2Options(location_select2);
                    } else {
                        $.confirm({
                            title: 'Message!',
                            content: 'Could not get location data!',
                            type: 'orange',
                            typeAnimated: true,
                            buttons: {
                                close: {
                                    text: 'Close',
                                },
                            }
                        });
                    }
                });
        },

        submit(){
            this.expected_at= $('#expected_at').val();
            if(!this.expected_at){
                $.confirm({
                    title: 'Message!',
                    content: 'Please fill expected delivery field!',
                    type: 'orange',
                    typeAnimated: true,
                    buttons: {
                        close: {
                            text: 'Close',
                        },
                    }
                });
                return false;
            }
            this.$validator.validateAll().then((result) => {
                if(result) {
                axios.post(url+"/booking/store",{
                    'customer_id':this.customer_id,
                    'expected_at':this.expected_at,
                    'product_compartments':this.product_compartments,
                    'is_confirm': this.is_confirm
                }).then(res => {
                    if(res.data.success) {
                        window.location.replace(url + '/booking');
                    } else {
                        $.confirm({
                            title: 'Message!',
                            content: res.data.message,
                            type: 'orange',
                            typeAnimated: true,
                            buttons: {
                                close: {
                                    text: 'Close',
                                },
                            }
                        });
                    }
                }).catch(err => {
                    $.confirm({
                        title: 'Message!',
                        content: 'Can not create booking!',
                        type: 'orange',
                        typeAnimated: true,
                        buttons: {
                            close: {
                                text: 'Close',
                            },
                        }
                    });
                })
                } else {
                    window.scrollTo(0, 0);
                }
            })
        },

        checkVehicleNotInProductCompartment(vehicle_id) {
          return this.product_compartments.findIndex(product_compartment => {
              return this.compartments.findIndex(compartment => compartment.id === product_compartment.compartment_id && compartment.vehcle_id === vehicle_id) !== -1;
          }) === -1;
        },

        removeCompartment(index) {
            const compartment = this.compartments.find(compartment => compartment.id === this.product_compartments[index].compartment_id);
            Vue.delete(this.product_compartments, index);

            if(!compartment.original_direction && this.checkVehicleNotInProductCompartment(compartment.vehicle_id)) {
                this.compartments.forEach(item => {
                    if(item.vehicle_id === compartment.vehicle_id) {
                        item.direction_id = null;
                    }
                });
            }

            this.resetSelect2Options($('.compartment-select2'));
        },

        addProductCompartment()
        {
            if(!this.temp_product_compartment.location_id || !this.temp_product_compartment.compartment_id || !this.temp_product_compartment.product_id) {
                $.confirm({
                    title: 'Message!',
                    content: 'Please fill all field to add new order!',
                    type: 'orange',
                    typeAnimated: true,
                    buttons: {
                        close: {
                            text: 'Close',
                        },
                    }
                });
                return false;
            }

            if(this.product_compartments.findIndex(item => item.compartment_id === this.temp_product_compartment.compartment_id) !== -1) {
                $.confirm({
                    title: 'Message!',
                    content: 'Compartment already added!',
                    type: 'green',
                    typeAnimated: true,
                    buttons: {
                        ok: {
                            text: 'ok',
                            btnClass: 'btn-green',
                        },
                    }
                });
                return false;
            }

            const compartment = this.compartments.find(compartment => compartment.id === this.temp_product_compartment.compartment_id);
            const location = this.locations.find(location => location.id === this.temp_product_compartment.location_id);

            if(!compartment.original_direction_id) {
                this.compartments.forEach(item => {
                    if(item.vehicle_id === compartment.vehicle_id) {
                        item.direction_id = location.direction_id;
                    }
                });
            }

            this.product_compartments.push(Object.assign({}, this.temp_product_compartment));
            this.clearProductCompartment();
        },

        getCompartmentLabel(id)
        {
            const compartment = this.compartments.find(compartment => compartment.id === id);

            if(!compartment) {
                return '';
            }

            return compartment.license_plate + ' - ' + compartment.name + ' - ' +  compartment.amount;
        },

        resetSelect2Options(target)
        {
            var select2Instance = target.data('select2');
            var resetOptions = select2Instance.options.options;
            target.select2('destroy').select2(resetOptions)
        },

        clearProductCompartment()
        {
            this.temp_product_compartment = {};
            $('.location-select2').val(null).trigger('change');
            $('.product-select2').val(null).trigger('change');
            const compartment_select2 = $('.compartment-select2');
            compartment_select2.val(null).trigger('change');
            this.resetSelect2Options(compartment_select2);
        },

        showDirectionLocation(location_id)
        {
            const location = this.locations.find(location => location.id == location_id);
            if(!location) return null;
            return location.location_code + ' - ' + location.direction_name;
        },
        addStation() {
            this.data.booking_stations.push({
                'station_id': '',
                'customer_name': '',
                'station_name': '',
                'driver_name': '',
                'distance': '',
                'fuel_mission': '',
                'mission_allowance': '',
                'allowance_pump_type': ''
            })

            $('.select2').select2()
        },
        removeStation(index) {
            this.$delete(this.data.booking_stations, index)

            $('.select2').select2()
        },
        isExist(index, id){
            for(var j=0; j < this.data.booking_stations.length; j++){
                if(j != index && this.data.booking_stations[j].station_id == id){
                    return false;
                }
            }
            return true;
        },
        getInformation(index) {
            let station = this.stations.filter(x=>x.id == this.data.booking_stations[index].station_id);
            this.data.booking_stations[index].customer_name = station[index].customer.name
        }
    },

    watch: {
        customer_id(newValue, oldValue) {
            if(oldValue != null) {
                this.temp_product_compartment.location_id = null;
            }
        },

        'temp_product_compartment.location_id'() {
            const compartment_select2 = $('.compartment-select2');
            compartment_select2.val(null).trigger('change');
            this.resetSelect2Options(compartment_select2);
        },

        'data.booking_date': function() {
            let booking_date = moment(this.data.booking_date, 'DD-MM-YYYY')
            let count_from_booking_date = moment().diff(booking_date, 'days')

            if((parseInt(count_from_booking_date) * -1) + 1 > 2) { // Calculate date greater than 3 days from today
                this.errors.add({
                    field: 'booking_date_error',
                    msg: 'Booking date cannot greater than 3 days from today.',
              })
            }else{
                this.errors.remove('booking_date_error')
            }
        },
    },

    computed: {
        filtered_compartments()
        {
            return this.compartments.filter(compartment => {
                if(this.product_compartments.findIndex(item => item.compartment_id === compartment.id) !== -1) {
                    return false;
                }

                if(!this.locations || (!compartment.original_direction_id && !compartment.direction_id)) return true;

                const location = this.locations.find(location => location.id === this.temp_product_compartment.location_id);

                if(!location) {
                    return true;
                }
                return compartment.original_direction_id === location.direction_id || compartment.direction_id === location.direction_id;
            });
        }
    }
});
