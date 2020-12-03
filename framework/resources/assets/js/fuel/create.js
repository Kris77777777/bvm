new Vue({
    el: '#create_fuel',
    data: {
        data:{
            pump_consumption: null,
            default_mission_allowance: null,
            pump_built_in: null,
            fuel_consumption: null,
            fuel_for_mission: null,
            extra_mission_allowance: null,
            request_extra_fuel_mission: null,
            pump_required: 0,
            vehicle_id: null,
            delivery_id: null,
            noted: null,
            trip_distance: null,
        },
        vehicles:vehicles,
        deliveries:deliveries,
    },

    methods: {

        getFuelForMission(){
            if(this.data.fuel_consumption && this.data.trip_distance &&this.data.pump_required == "1") {
                if(this.data.pump_built_in == '0'){
                    $('#pump_consumtion').html("Pump Consumption  (EA 92)")
                    this.data.fuel_for_mission =  parseFloat(this.data.fuel_consumption)* parseFloat(this.data.trip_distance) + "("+this.data.pump_consumption+")";
                }
                else {
                    $('#pump_consumtion').html("Pump Consumption (DO)");
                    this.data.fuel_for_mission = parseFloat(this.data.fuel_consumption) * parseFloat(this.data.trip_distance) + parseFloat(this.data.pump_consumption);
                }
            }

            if(this.data.trip_distance && this.data.fuel_consumption &&this.data.pump_required == "0") {

                this.data.fuel_for_mission = parseFloat(this.data.trip_distance) * parseFloat(this.data.fuel_consumption);
            }
        },
        getFuelConsumption() {
            let fuelConsumption = this.vehicles.find(x=>x.id == this.data.vehicle_id);
            this.data.fuel_consumption = fuelConsumption.fuel_consumption;
            this.data.pump_built_in = fuelConsumption.pump_built_in;
            this.data.pump_consumption = fuelConsumption.pump_consumption;
        },

        getTripDistance(){
            let delivery = this.deliveries.find(x=>x.id == this.data.delivery_id);
            this.data.trip_distance = delivery.km;
            this.data.default_mission_allowance = delivery.mission_allowance;
        },
        submit() {
            this.data.fuel_for_mission = $('#fuel_for_mission').val();
            axios.post(url+`/fuel/store`,this.data
            ).then(res => {
                if(res.data.success) {
                    window.location.replace(url + '/fuel');
                } else {
                    $.confirm({
                        title: 'Message!',
                        content: 'Can not create fuel!',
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
                    content: 'Can not create fuel!',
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
        },
        'data.vehicle_id' () {
            this.data.delivery_id = null;
            $("#delivery_id").val(null).trigger('change');
        }
    },
    computed: {
        filtered_deliveries() {
            return this.deliveries.filter(delivery => delivery.vehicle_id == this.data.vehicle_id);
        },

        total_mission_allowance() {
            let amount = 0;

            if(this.data.default_mission_allowance)
                amount += parseFloat(this.data.default_mission_allowance);

            if(this.data.extra_mission_allowance)
                amount += parseFloat(this.data.extra_mission_allowance);

            return amount;
        },

        total_fuel_mission() {
            let amount = 0;

            if(this.data.fuel_for_mission)
                amount += parseFloat(this.data.fuel_for_mission);

            if(this.data.fuel_for_mission)
                amount += parseFloat(this.data.request_extra_fuel_mission);

            return amount;
        },
    }
});
