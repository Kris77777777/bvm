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
        compartments: [],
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
        note: '',
        customers: customers,
        vehicles: vehicles,
        total_products: [],
        location_count: []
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
                        'status': this.status,
                        'note': this.note,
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
            this.getTotalProductAmount()
        },

        addProductCompartment()
        {
            if(!this.temp_product_compartment.location_id || !this.temp_product_compartment.compartment_id || !this.temp_product_compartment.product_id) {
                $.confirm({
                    title: 'Message!',
                    content: 'Please fill all fields to add new order!',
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

            if(this.location_count.length == 2 && this.location_count.findIndex(item => item === this.temp_product_compartment.location_id) == -1) {
                $.confirm({
                    title: 'Message!',
                    content: 'Can not add more than two locations!',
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

            const station = stations.find(station => station.customer_id === this.customer_id);   

            this.temp_product_compartment.main_direction_id = station ? station.main_direction_id : ''
            this.product_compartments.push(Object.assign({}, this.temp_product_compartment));

            if(this.location_count.length < 2 && this.location_count.findIndex(item => item === this.temp_product_compartment.location_id) == -1) {
                this.location_count.push(this.temp_product_compartment.location_id);
            }

            this.clearProductCompartment();
            this.getTotalProductAmount()
        },


        getCompartmentLabel(id)
        {
            const compartment = this.compartments.find(compartment => compartment.id === id);

            if(!compartment) {
                return '';
            }

            return compartment.license_plate + ' - ' + compartment.name_with_amount;
        },

        clearProductCompartment()
        {
            this.temp_product_compartment = {};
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
            this.compartments = []
            if(this.vehicle_id) {
                this.product_compartments = []
            }

            return this.compartments = compartments.filter(x => x.vehicle_id == this.vehicle_id)

        },
        getAmount(id) {
            let compartment = this.compartments.filter(com => com.id == id)
            if(compartment) {
                this.temp_product_compartment.amount = compartment[0].amount
            }
        },
        getTotalProductAmount() {
            let sumsArray = {}

            this.product_compartments.forEach(item => {
                let sums = sumsArray[item.product_id]
                if (sums) {
                    sums.amount =  parseFloat(sums.amount) + parseFloat(item.amount) 
                } else {
                  sumsArray[item.product_id] = {
                    product_id: item.product_id,
                    amount: item.amount,
                  }
                }
            })

            this.total_products = sumsArray;
            
        },
    },

    watch: {
        customer_id() {
            this.locations = stations.filter(station => station.customer_id === this.customer_id);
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
        total_seleted_amount() {
            return this.product_compartments.reduce((total, compartment) => {
                return total += parseFloat(compartment.amount)
            }, 0)
        },
    }
});
