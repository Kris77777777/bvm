new Vue({
    el: '#EditMaintenance',
    data: {
        maintenance_vendors: maintenance_vendors,
        temp: {
            vendor_id: null,
            amount: 0,
            note: null,
            files: [],
            status: 'pending'
        }
    },

    methods: {
        addMaintenanceVendor()
        {
            axios.post('/maintenance_vendor', this.temp)
                .then(res => {
                    if(res.data.success) {
                        this.maintenance_vendors.push(res.data.data);
                    } else {
                        alert(res.data.message);
                    }
                }).catch(err => {
                    console.log(err);
                });
        }
    }
});