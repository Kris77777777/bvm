import DatePicker from 'vue2-datepicker';
import 'vue2-datepicker/index.css';
import SingleSelect from '../components/SingleSelect';

new Vue({
    el: '#createDelivery',
    components: {
        DatePicker,
        SingleSelect
    },
    data: {
        data: {
            vehicle_id: '',
            direction_id: '',
            delivery_date: '',
            expect_return_date: '',
            expect_complete_delivery_date: '',
            second_driver_id: '',
            driver_id: '',
        },
        orders: orders,
        drivers: drivers,
        vehicles: vehicles,
        directions: directions,
        selected_orders: []
    },

    methods: {
        disableDate(date) {
            return moment(date).format('YYYY-MM-DD') < moment(new Date()).format('YYYY-MM-DD');
        },
        selectCompartment(index)
        {
            const order = this.filtered_orders[index];

            console.log("order", order)
            // if(!this.selected_track_info) {
            //     Vue.set(this.data, 'vehicle_id', order.vehicle_id);
            //     $('.truck-select2').val(order.vehicle_id).trigger('change');
            // }

            // if(order.main_direction_id != this.data.direction_id) {
            //     Vue.set(this.data, 'direction_id', order.main_direction_id);
            //     $('.direction-select2').val(order.main_direction_id).trigger('change');
            // }

            const compartment = this.selected_track_info.compartments.find(compartment => !compartment.is_selected && compartment.amount == order.compartment_amount);
            compartment.is_selected = true;

            this.selected_orders.push(order);
        },

        removeSelectCompartment(index)
        {
            const selected_order = this.selected_orders[index];

            const compartment = this.selected_track_info.compartments.find(compartment => compartment.amount == selected_order.compartment_amount && compartment.is_selected);
            compartment.is_selected = false;

            this.selected_orders.splice(index, 1);
        },

        submit()
        {
            const delivery_date =  $('#deliveryDate').val();
            const expected_date =  $('#expectedDate').val();
            const expected_completed_delivery_date= $('#expected_completed_delivery_date').val();
            this.$validator.validateAll().then((result) => {
                if(result) {
                    axios.post(url+"/delivery/store",{
                        'vehicle_id':this.data.vehicle_id,
                        'delivery_date':delivery_date,
                        'seal_number': this.data.seal_number,
                        'warehouse_export_card' :this.data.warehouse_export_card,
                        'second_driver' : this.data.second_driver,
                        'customs_card' : this.data.customs_card,
                        'expected_date': expected_date,
                        'expected_completed_delivery_date':expected_completed_delivery_date,
                        'description': this.data.description,
                        'selected_orders': this.selected_orders.map(order => { return {'booking_id': order.booking_id, 'compartment_id' : order.compartment_id}}),
                    }).then(res => {
                        if(res.data.success) {
                            window.location.replace(url + '/delivery');
                        } else {
                            $.confirm({
                                title: 'Message!',
                                content: 'Can not delivery!',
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
                            content: 'Can not delivery!',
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
        }
    },

    computed:
    {
        filtered_orders() {
            return this.orders.filter(order => {
                if(this.data.direction_id != null && order.main_direction_id != this.data.direction_id) return false;

                if(this.selected_orders.find(selected_order => selected_order.booking_id == order.booking_id && selected_order.compartment_id == order.compartment_id)) return false;

                if(this.data.vehicle_id != null) {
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
        }
    },

    watch: {
        // 'data.vehicle_id'(newValue, oldValue) {
        //     if(oldValue != null) {
        //         const vehicle = this.vehicles.find(vehicle => vehicle.id  == oldValue);

        //         vehicle.compartments.forEach(compartment => {
        //             compartment.is_selected = false;
        //         });
        //     }
        // },
    }
});