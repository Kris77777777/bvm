new Vue({
    el: '#prepareDelivery',
    data: {
        trucks:null,
    },
    mounted() {
        axios
            .get(url + '/daily_transaction/listTruck')
            .then(response => {
                if (response.data.success) {
                    this.trucks = response.data.data;
                } else {
                    alert('Could not get data');
                }
            });
    },
    methods: {

    }
});
