 new Vue({
    el: '#info-tab',
    data: {
        data:vehicles,
        ve_image:''
    },

    methods: {
        getMaximum_Delivery_Distance(){
            if(this.data.maximum_delivery_distance && this.data.fuel_consumption && this.data.pump_consumption && this.data.pump_built_in == "1") {
                this.data.fuel_for_mission = parseFloat(this.data.maximum_delivery_distance) * parseFloat(this.data.fuel_consumption) + parseFloat(this.data.pump_consumption);
            }
            if(this.data.maximum_delivery_distance && this.data.fuel_consumption && this.data.pump_consumption && this.data.pump_built_in == "0") {
                this.data.fuel_for_mission = parseFloat(this.data.maximum_delivery_distance) * parseFloat(this.data.fuel_consumption) +"("+this.data.pump_consumption+")";
            }
        },

        uploadImage(event) {
            let image = event.target.files[0];
            let reader = new FileReader();
            reader.readAsDataURL(image);
            reader.onload = event =>{
                this.data.ve_image = event.target.result
                this.data.vehicle_image = event.target.result
            }
        },
        submit() {
            this.data.reg_exp_date=$('#reg_exp_date').val();
            this.data.lic_exp_date=$('#lic_exp_date').val();
            axios.post(`/vehicles/${vehicles.id}`,this.data,
            {
                'image':this.ve_image
            }).then(res => {
                if(res.data.success) {
                    window.location.href = '/vehicles';
                } else {
                    $.confirm({
                        title: 'Message!',
                        content: 'Can not update vehicle!',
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
                    content: 'Can not update vehicle!',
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
    },
     watch: {
         'data.maximum_delivery_distance'() {
             this.getMaximum_Delivery_Distance();
         },
         'data.pump_consumption'(){
             this.getMaximum_Delivery_Distance();
         },
         'data.fuel_consumption' (){
             this.getMaximum_Delivery_Distance();
         },
         'data.pump_built_in' (){
             this.getMaximum_Delivery_Distance();
         }
     }
});
