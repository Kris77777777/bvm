import SingleSelect from '../components/SingleSelect';

new Vue({
    el: '#stock_tracking',
    components: {
        SingleSelect
    },
    data: {
        data: {
            id: data.id,
            qty: data.qty,
            reserved_qty: data.reserved_qty,
            available_qty: 0,
            booked_qty: data.booked_qty,
            total_booked_qty: data.total_booked_qty || 0,
            pending_reserve_count: data.pending_reserve_count || 0,
            adjustment: {
                product_id: data.id,
                qty: '',
                note: '',
                stock_adjustment_type_id: ''
            }
        },
        stock_adjustment_types: stock_adjustment_types
    },
    mounted() {
        this.calculateStock()
    },
    methods: {
        calculateStock() {
            // this.data.available_qty = parseInt(this.data.qty) - (parseInt(this.data.total_booked_qty) + parseInt(this.data.reserved_qty) + parseInt(data.mission_qty))
            this.data.available_qty = parseInt(this.data.qty) - parseInt(this.data.booked_qty)
        },
        save() {
            axios.post(`/product/balance/store`, this.data.adjustment)
            .then(response => {
                if (response.data.success) {
                    location.reload();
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
                showAlertError('Can not add stock');
            });
        },
        submit() {
            this.$validator.validateAll().then((result) => {
                if (result) {
                    this.save();
                } else {
                    //set Window location to top
                    window.scrollTo(0, 0);
                }
            })
        },
        saveReserveStock() {
            if(!this.data.reserved_qty) {
                return this.errors.add({
                    field: 'reserve_stock',
                    msg: 'The Reserve Stock field is required'
                })
            }
            axios.post(`/product/balance/reserve/${this.data.adjustment.product_id}`, this.data)
            .then(response => {
                if (response.data.success) {
                    location.reload();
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
                showAlertError('Can not add stock');
            });
        },
        switchReserveButton()
        {
            $('#reserve_stock').attr("disabled", false);
            $('#button_update').attr('hidden', true)
            $('#button_save').attr('hidden', false)
        },
        settle() {
            axios.post(`/product/${this.data.id}/settle`, null)
            .then(response => {
                if (response.data.success) {
                    location.reload();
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
                showAlertError('Can not settle stock');
            });
        }
    },
    watch: {
        'data.adjustment.qty': function(val) {
            $('#reserve_stock').attr("disabled", true);
            $('#button_update').attr('hidden', false)
            $('#button_save').attr('hidden', true)

            this.errors.clear()
        }
    }
});