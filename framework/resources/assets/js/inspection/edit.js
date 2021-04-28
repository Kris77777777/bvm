import DatePicker from 'vue2-datepicker';
import 'vue2-datepicker/index.css';

new Vue({
    el:'#editInspection',
    components: {
        DatePicker,
    },
    data:{
       data: data,
        vehicles: vehicles,
    },
    mounted() {
        this.data.inspection_date = moment(this.data.inspection_date).format('DD-MM-YYYY HH:mm:ss')
    },
    methods: {
        save() {
            axios.patch(`/vehicle-inspection/${this.data.id}`, this.data)
            .then(response => {
                if (response.data.success) {
                    window.location.href = '/vehicle-inspection';
                } else {
                   $.confirm({
                     title: 'Message!',
                     content:  'Oop! Something went wrong.',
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

        checkAll(index) {
            this.data.question_groups[index].questions.forEach(question => {
                return question.answer = this.data.question_groups[index].is_all
            })
        }
    },
})