
new Vue({
    el:'#createInspectionQuestionGroup',
    data:{
       data:{
            name: '',
            sort: 1,
        },
    },
    methods: {
        save() {
            axios.post(`/inspection-question-group/store`, this.data)
            .then(response => {
                if (response.data.success) {
                    window.location.href = '/inspection-question-group';
                } else {
                   $.confirm({
                     title: 'Message!',
                     content: 'Oop! Something went wrong.',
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
                console.log('error')
            });
        },
     
        submit() {
            this.$validator.validateAll().then((result) => {
                let save = true;
                if (result && save) { // result and save are true
                    this.save();
                } else {
                    //set Window location to top
                    window.scrollTo(0, 0);
                }
     
            })
        },
    },  
})
