new Vue({
    el: '#EditStation',
    data: {
        id: station.id,
        code: station.code,
        name: station.name,
        maximum_storage_capacity: station.maximum_storage_capacity,
        station_types:station_types,
        station_type_id:station.station_types
    },
    methods: {
        updateStation()
        {
            axios.post(url+`station/update`,{
                'id':this.id,
                'name':this.name,
                'code':this.code,
                'maximum_storage_capacity':this.maximum_storage_capacity
            }).then(res => {
                if(res.data.success) {
                    window.location.replace(url + '/stations');
                } else {
                    $.alert({
                        title: 'Message!',
                        content: 'Something went wrong!',
                    });
                    $.confirm({
                        title: 'Message!',
                        content: 'Something went wrong!',
                        type: 'red',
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
                    content: 'Something went wrong!',
                    type: 'red',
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
});