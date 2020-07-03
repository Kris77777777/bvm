new Vue({
    el: '#create_fuel',
    data: {
        data:{
            'fuel_for_mission':'',
            'extra_mission_allowance':'',
            'request_extra_fuel_mission':'',
            'approved_by':'',
            'checked_by':'',
            'underground_tank':'',
            'vehicle_id':'',
            'delivery_id':'',
            'noted':''
        },
        'delivery_distance':'',
        'pump_consumption':'',
        'fuel_consumption':'',
        'pump_built_in':'',
        'vehicles':vehicles,
    },

    methods: {
        getFuelForMission(){
            if(this.fuel_consumption && this.pump_consumption && this.pump_built_in == "1") {
                this.data.fuel_for_mission =  parseFloat(this.fuel_consumption)* parseFloat(this.delivery_distance) + parseFloat(this.data.pump_consumption);
            }
            if(this.delivery_distance && this.fuel_consumption && this.pump_consumption && this.pump_built_in == "0") {
                this.data.fuel_for_mission = parseFloat(this.delivery_distance) * parseFloat(this.fuel_consumption) +"("+this.pump_consumption+")";
            }
        },
        getFuelConsumption() {
            let fuelConsumption=this.vehicles.find(x=>x.id==this.data.vehicle_id);
            this.fuel_consumption=fuelConsumption.fuel_consumption;
        },
        submit() {

            axios.post(url+`/fuel/store`,this.data
            ).then(res => {
                if(res.data.success) {
                    window.location.href = '/vehicles';
                } else {
                    $.confirm({
                        title: 'Message!',
                        content: 'Can not create vehicle!',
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
                    content: 'Can not create vehicle!',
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
        'delivery_distance'() {
            this.getFuelForMission();
        },
        'pump_consumption'(){
            this.getFuelForMission();
        },
        'fuel_consumption' (){
            this.getFuelForMission();
        },
        'pump_built_in' (){
            this.getFuelForMission();
        }
    }
});
