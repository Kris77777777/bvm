import DatePicker from 'vue2-datepicker';
import 'vue2-datepicker/index.css';
import SingleSelect from '../components/SingleSelect';

new Vue({
    el: '#createBooking',
    components: {
        DatePicker,
        SingleSelect
    },
    data: {
        locations: [],
        products: products,
        compartments: compartments,
        customer_id:'',
        expected_at:'',
        description:'',
        product_compartments:[],
        temp_product_compartment:{},
        id: '',
        booking_date: '',
        phone_number: '',
        status: 'pending',
        vehicle_id: '',
        customers: customers,
        vehicles: vehicles,
    },

    mounted() {
        this.booking_date = moment().format('DD-MM-YY')
    },

    methods: {
        getCustomerPhoneNumber() {
            const customer = this.customers.find(customer => customer.id == this.customer_id);
            this.phone_number = customer ? customer.phone_number : ''
        },
        disableDate(date) {
            return moment(date).format('YYYY-MM-DD') < moment(new Date()).format('YYYY-MM-DD');
        },

        submit(){
            this.$validator.validateAll().then((result) => {
                if(result) {
                    axios.post("/booking/store",{
                        'customer_id':this.customer_id,
                        'vehicle_id': this.vehicle_id,
                        'expected_at':this.expected_at,
                        'booking_date':this.booking_date,
                        'phone_number':this.phone_number,
                        'product_compartments':this.product_compartments,
                        'status': this.status
                    }).then(res => {
                        if(res.data.success) {
                            window.location.replace('/booking');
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

            // const compartment = this.compartments.find(compartment => compartment.id === this.temp_product_compartment.compartment_id);
            const station = stations.find(station => station.customer_id === this.customer_id);   

            // if(!compartment.original_direction_id) {
            //     this.compartments.forEach(item => {
            //         if(item.vehicle_id === compartment.vehicle_id) {
            //             item.direction_id = station.direction_id;
            //         }
            //     });
            // }
            this.temp_product_compartment.main_direction_id = station ? station.main_direction_id : ''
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
            return location.location_direction;
        },

        showProductName(product_id)
        {
            const product = this.products.find(product => product.id == product_id);
            if(!product) return null;
            return product.name;
        },
        getVehicleCompartments() {
            this.clearProductCompartment()

            return this.compartments = compartments.filter(x => x.vehicle_id == this.vehicle_id)
        }
    },

    watch: {
        customer_id() {
            this.locations = stations.filter(station => station.customer_id === this.customer_id);
        },

        'temp_product_compartment.location_id'() {
            const compartment_select2 = $('.compartment-select2');
            compartment_select2.val(null).trigger('change');
            this.resetSelect2Options(compartment_select2);
        },

        'data.booking_date': function() {
            let booking_date = moment(this.booking_date, 'DD-MM-YY')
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

                if(!this.locations || !compartment.direction_id) return true;

                const location = this.locations.find(location => location.id === this.temp_product_compartment.location_id);

                if(!location) {
                    return true;
                }
            });
        }
    }
});
