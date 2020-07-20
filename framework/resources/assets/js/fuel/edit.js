new Vue({
    el: '#edit_fuel',
    data: {
        data:data,
        'vehicles':vehicles,
        'deliveries':deliveries,
    },
    mounted(){
            if(this.data.fuel_consumption && this.data.trip_distance &&this.data.pump_required == "1") {
                this.data.fuel_for_mission =  parseFloat(this.data.fuel_consumption)* parseFloat(this.data.trip_distance) + parseFloat(this.data.pump_consumption);
            }
            if(this.data.trip_distance && this.data.fuel_consumption &&this.data.pump_required=="0") {

                this.data.fuel_for_mission = parseFloat(this.data.trip_distance) * parseFloat(this.data.fuel_consumption);
            }

            let fuelConsumption=this.vehicles.find(x=>x.id==this.data.vehicle_id);
            this.data.fuel_consumption=fuelConsumption.fuel_consumption;
            this.data.pump_built_in = fuelConsumption.pump_built_in;
            this.data.pump_consumption=fuelConsumption.pump_consumption;

            let delivery=this.deliveries.find(x=>x.id==this.data.delivery_id);
            this.data.trip_distance=delivery.km;
            this.data.default_mission_allowance=delivery.mission_allowance;

    },
    methods: {
        getFuelForMission(){
            if(this.data.fuel_consumption && this.data.trip_distance &&this.data.pump_required == "1") {
                this.data.fuel_for_mission =  parseFloat(this.data.fuel_consumption)* parseFloat(this.data.trip_distance) + parseFloat(this.data.pump_consumption);
            }
            if(this.data.trip_distance && this.data.fuel_consumption &&this.data.pump_required=="0") {

                this.data.fuel_for_mission = parseFloat(this.data.trip_distance) * parseFloat(this.data.fuel_consumption);
            }
        },
        getFuelConsumption() {
            let fuelConsumption=this.vehicles.find(x=>x.id==this.data.vehicle_id);
            this.data.fuel_consumption=fuelConsumption.fuel_consumption;
            this.data.pump_built_in = fuelConsumption.pump_built_in;
            this.data.pump_consumption=fuelConsumption.pump_consumption;
        },

        getTripDistance(){
            let delivery=this.deliveries.find(x=>x.id==this.data.delivery_id);
            this.data.trip_distance=delivery.km;
            this.data.default_mission_allowance=delivery.mission_allowance;
        },
        submit() {

            axios.post(url+`/fuel/${data.id}/update`,this.data
            ).then(res => {
                if(res.data.success) {
                    window.location.replace(url + '/fuel');
                } else {
                    $.confirm({
                        title: 'Message!',
                        content: 'Can not edit fuel!',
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
        'data.trip_distance'() {
            this.getFuelForMission();
        },
        // 'pump_consumption'(){
        //     this.getFuelForMission();
        // },
        'data.fuel_consumption' (){
            this.getFuelForMission();
        },
        'data.pump_required' (){
            this.getFuelForMission();
        }
    }
});
