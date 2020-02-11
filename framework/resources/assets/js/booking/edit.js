
new Vue({
    el:'#editBooking',
    data:{
            customers: '',
            locations: '',
            drivers:'',
            products: '',
            selected_driver_index:'',
            selected_product_index: null,
            selected_compartment_index: null,
            compartments: null,
            driver_id: '',
            driver_ID:edit.driver_id,
            customer_id: '',
            customer_location_id: edit.customer_location_id,
            expected_at: '',
            description: '',
            pickup: '',
            compartment_id: '',
            product_id: '',
            product_and_compartment_ids: [],
            selected:'',
    },
    mounted() {
        this.customer_id = $('#customer_id').val();
        axios
            .get(url + '/customers/location/list_by_customer?customer_id=' + this.customer_id)
            .then(response => {
                if (response.data.success) {
                    this.locations = response.data.data;
                    this.getTruck();
                } else {
                    alert('Could not get data');
                }
            });
    },
    methods:{
        getTruck() {
            this.customer_id= $('#customer_id').val();
            axios.get(url + "/booking/truck/list_by_customer_id?customer_location_id="+this.customer_location_id+"&customer_id="+this.customer_id)
                .then(response=>{
                    if(response.data.success){
                        this.drivers = response.data.data;
                        if(this.driver_ID) {
                            this.selected = this.drivers.findIndex(driver => {driver.driver_id== this.driver_ID});
                            console.log(this.drivers.findIndex(driver=>driver.driver_id));
                        }
                    }
                    else {
                        alert('Could not get data');
                    }
                })
        },
        getAvailableCompartment() {
            axios.get(url+"/product/list")
                .then(response=>{
                    if(response.data.success){
                        this.products=response.data.data;
                    }
                    else{
                        alert('could not get data');
                    }
                })
        },

        submit(){
            this.expected_at= $('#expected_at').val();
            this.booking_id=$('#boooking_id').val();
            axios.post(url+"/booking/update",{
                'booking_id':this.booking_id,
                'customer_location_id' : this.customer_location_id,
                'customer_id':this.customer_id,
                'driver_id':this.driver_id,
                'expected_at':this.expected_at,
                'product_and_compartment_ids':this.product_and_compartment_ids,
            })
        },
        submitCompartment() {
            this.product_and_compartment_ids.push({
                product_id: this.products[this.selected_product_index].id,
                product_name: this.products[this.selected_product_index].name,
                compartment_id: this.compartments[this.selected_compartment_index].id,
                compartment_name: this.compartments[this.selected_compartment_index].name,
                compartment_amount:this.compartments[this.selected_compartment_index].amount
            });
        },
        removeCompartment(index) {
            Vue.delete(this.product_and_compartment_ids, index);
        },
    },
    watch: {
        selected_driver_index() {
            this.driver_id = this.drivers[this.selected_driver_index].driver_id;
            this.compartments = this.drivers[this.selected_driver_index].available_compartments;
        }
    }
});