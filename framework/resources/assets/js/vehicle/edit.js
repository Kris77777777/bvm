 new Vue({
    el: '#info-tab',
    data: {
        data:vehicles,
        ve_image:'',
        // 'fuel_for_mission':''
    },
    mounted() {
        // if(this.data.fuel_consumption && this.data.pump_consumption && this.data.pump_built_in == "1")
        //     {
        //     this.fuel_for_mission = parseFloat(this.data.fuel_consumption) + parseFloat(this.data.pump_consumption);
        //     }
        // if (this.data.fuel_consumption && this.data.pump_consumption && this.data.pump_built_in == "0") {
        //     this.fuel_for_mission = parseFloat(this.data.fuel_consumption) + "(" + this.data.pump_consumption + ")";
        //     }
        },
    methods: {
        // getFuelForMission(){
        //     if(this.data.fuel_consumption && this.data.pump_consumption && this.data.pump_built_in == "1") {
        //         this.fuel_for_mission = parseFloat(this.data.fuel_consumption) + parseFloat(this.data.pump_consumption);
        //     }
        //     if(this.data.fuel_consumption && this.data.pump_consumption && this.data.pump_built_in == "0") {
        //         this.fuel_for_mission = parseFloat(this.data.fuel_consumption) +"("+this.data.pump_consumption+")";
        //     }
        // },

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
            axios.post(url+`/vehicles/${vehicles.id}`,this.data,
            {
                'image':this.ve_image
            }).then(res => {
                if(res.data.success) {
                    window.location.replace(url + '/vehicles');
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
         'data.pump_consumption'(){
             this.getFuelForMission();
         },
         'data.fuel_consumption' (){
             this.getFuelForMission();
         },
         'data.pump_built_in' (){
             this.getFuelForMission();
         }
     }
});
