import DatePicker from 'vue2-datepicker';
import 'vue2-datepicker/index.css';
import SingleSelect from '../components/SingleSelect';

new Vue({
    el: '#editDelivery',
    components: {
        DatePicker,
        SingleSelect
    },
    data: {
        data: data,
        orders: orders,
        drivers: drivers,
        vehicles: vehicles,
        products: products,
        bookings: bookings,
        directions: directions,
        selected_orders: selected_orders,
        selected_descriptions: [data.description]
    },
    mounted() {
        this.data.delivery_date = moment(this.data.delivery_date).format('DD-MM-YY')
        this.data.expect_return_date = moment(this.data.expect_return_date).format('DD-MM-YY')
        this.data.expect_complete_delivery_date = moment(this.data.expect_complete_delivery_date).format('DD-MM-YY')
    },
    methods: {
        disableDate(date) {
            return moment(date).format('YYYY-MM-DD') < moment(new Date()).format('YYYY-MM-DD');
        },
        selectCompartment(index)
        {
            const order = this.filtered_orders[index];

            const compartment = this.selected_track_info.compartments.find(compartment => !compartment.is_selected && compartment.amount == order.compartment_amount);
            compartment.is_selected = true;

            this.selected_orders.push(order);
            const booking = this.bookings.filter(booking => booking.id == order.booking_id)
            if(booking) {
                this.selected_descriptions.push(booking[0].note)
                this.data.description = this.selected_descriptions.toString()
                this.data.description = this.data.description.replace(/,/g, ", ");
            }

            this.getMissionAllowance()
        },

        removeSelectCompartment(index)
        {
            const selected_order = this.selected_orders[index];

            const compartment = this.selected_track_info.compartments.find(compartment => compartment.amount == selected_order.compartment_amount && compartment.is_selected);
            
            if(compartment) compartment.is_selected = false;

            this.selected_orders.splice(index, 1);

            this.getMissionAllowance()
        },

        save()
        {
            var check_date = true;
            var msg_order = null;
            var count_order = 0;
            this.selected_orders.forEach(order => {
                if (order.expect_delivery_date != this.data.delivery_date) {
                    check_date = false;
                    count_order += 1;
                }
            });
            if (check_date) {
                this.data.selected_orders = this.selected_orders.map(order => { return {'booking_id': order.booking_id, 'compartment_id' : order.compartment_id}})
                axios.post("/delivery/"+data.id+"/update", this.data).then(res => {
                    if(res.data.success) {
                        window.location.replace('/delivery');
                    } else {
                        let msg = ''
                        if(res.data.message.trip_order) {
                            msg = res.data.message.trip_order.toString()
                        }else if(res.data.message.selected_orders) {
                            msg = res.data.message.selected_orders.toString()
                        }
                        else {
                            msg = res.data.message.toString()
                        }
                        $.confirm({
                            title: 'Message!',
                            content: msg,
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
                    var msg = ''
                    if(err.response.data) {
                        msg = err.response.data.message || ''
                    }
                    $.confirm({
                        title: 'Message!',
                        content: msg,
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
                if (count_order > 1) {
                    msg_order = count_order;
                    msg_order = "The expected delivery date of " + count_order + " seleted orders doesn't match the selected delivery date.";
                } else {
                    msg_order = "The expected delivery date of a seleted order doesn't match the selected delivery date.";
                }
                $.confirm({
                    title: 'Message!',
                    content: msg_order,
                    type: 'orange',
                    typeAnimated: true,
                    buttons: {
                        close: {
                            text: 'Close',
                        },
                    }
                });
            }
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

        getMissionAllowance()
        {
            var amount_arr = []
            var distance_arr = []
            this.selected_orders.map(function(order) {
                amount_arr.push(order.mission_allowance)
                distance_arr.push(order.distance)
            })

            let vehicle = this.vehicles.filter(vehicle => vehicle.id  == this.data.vehicle_id);
            this.data.mission_allowance = Math.max(...amount_arr);
            var max_distance = (parseFloat(Math.max(...distance_arr)) + parseFloat(this.data.additional_km)) * 2;
            this.data.fuel_for_mission = Math.round(max_distance * parseFloat(vehicle[0].fuel_consumption_rate));
        },
        
        additionalFuel()
        {
            let vehicle = this.vehicles.filter(vehicle => vehicle.id  == this.data.vehicle_id);
            if (this.selected_orders.length > 0) {
                var distance_arr = []
                this.selected_orders.map(function(order) {
                    distance_arr.push(order.distance)
                })
                var max_distance = (parseFloat(Math.max(...distance_arr)) + parseFloat(this.data.additional_km)) * 2;
            } else {
                var max_distance = parseFloat(this.data.additional_km) * 2;
            }
            this.data.fuel_for_mission = Math.round(max_distance * parseFloat(vehicle[0].fuel_consumption_rate));
        }
    },

    computed:
        {
            filtered_orders() {
                return this.orders.filter(order => {
                    // if(this.data.direction_id && order.main_direction_id != this.data.direction_id) return false;
                    if(this.data.delivery_date && order.expect_delivery_date != this.data.delivery_date) return false;

                    if(!this.selected_track_info) {
                        this.data.vehicle_id = ''
                    }

                    if(this.data.vehicle_id && order.vehicle_id != this.data.vehicle_id) return false;
    
                    if(this.selected_orders.find(selected_order => selected_order.booking_id == order.booking_id && selected_order.compartment_id == order.compartment_id)) return false;

                    if(this.data.vehicle_id) {
                        let can_select = false;
                        this.selected_track_info.compartments.forEach(compartment => {
                            if(!compartment.is_selected && compartment.amount == order.compartment_amount) {
                                can_select = true;
                            }
                        });
    
                        return can_select;
                    }

                    return true;
                });
            },
            selected_track_info()
            {
                return this.vehicles.find(vehicle => vehicle.id  == this.data.vehicle_id);
            },

            second_drivers() {
                if(this.data.driver_id == this.data.second_driver_id) this.data.second_driver_id = ''
                return drivers.filter(driver => driver.id != this.data.driver_id)
            },

            total_fuel_mission() {
                return parseFloat(this.data.fuel_for_mission) + parseFloat(this.data.additional_fuel_for_mission)
            }
        },

    watch: {
        'data.vehicle_id'() {
            const vehicle = this.vehicles.find(vehicle => vehicle.id  == this.data.vehicle_id);
            if(vehicle) {
                vehicle.compartments.forEach(compartment => {
                    compartment.is_selected = false;
                });
            }

            this.selected_orders = []
            this.data.fuel_for_mission = 0
            this.data.mission_allowance = 0
            if (this.data.additional_km > 0) {
                this.additionalFuel()
            }
            let driver = drivers.filter(driver => driver.vehicle_id == this.data.vehicle_id)
            this.data.driver_id = driver != '' ? driver[0].id : ''
            if(this.data.driver_id == this.data.second_driver_id) this.data.second_driver_id = ''
        },

        'data.fuel_for_mission': function() {
            let product = products.filter(product => product.id == this.data.product_id) || ''
            if(this.data.product_id) {
                if(product[0].available_qty < this.data.fuel_for_mission) {
                    this.errors.add({
                        field: 'product',
                        msg: 'The Product is not enough in stock.'
                    })
                }else{
                    this.errors.remove('product')
                }
            }
        },
        'data.additional_km': function() {
            if(this.data.vehicle_id != '') this.additionalFuel()
        },
        'selected_orders': function() {
            if(this.selected_orders.length == 0) {
                this.data.mission_allowance = 0;
                this.data.fuel_for_mission = 0;
            }
        }
    }
});