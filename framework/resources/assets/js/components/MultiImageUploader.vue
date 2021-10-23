<template>
    <div class="row">
        <div class="col-sm-4 col-md-2 text-center" v-for="(image, index) in meidas" :key="index">
            <img 
                :src="!image.content ? defaultImage : image.content" 
                :width="pw"
                :height="ph"
                alt="" 
                class="img-fluid"
                @click="chooseImage(index)"
                style="height: 180px; width: 100%; display: block; cursor: pointer;"/>

            <input
                type="file"
                accept="image/jpeg,image/png,image/jpg,image/gif"
                v-validate="'image'"
                :name="'image' + index"
                data-vv-as="Image"
                ref="choosefile"
                @change="uploadImages($event, index)"
                style="display: none;"
                :data-size="size"/>

                <span class="text-danger"> {{errors.first('image' + index)}} </span>

            <button type="button" 
                class="btn btn-link text-danger"
                @click="removeImage(index)">
                Remove
            </button>
        </div>
        <div class="col-sm-4 col-md-2 col-x-12">
            <button class="btn btn-primary"
                @click="addImage()"
                type="button">
                <i class="fa fa-plus"></i>
                Add Image
            </button>
            <p class="small text-info">** Image should be .jpg, .jpeg, .png, .gif</p>
        </div>
    </div>
</template>

<script>
export default {
    name: 'MultiImageUploader',
    data: function() {
        return {
            meidas: [{
                content: '',
                media_id: ''
            }]
        }
    },
    mounted() {
        if(this.value.length > 0) {
            this.meidas = this.value.map((val, index) => {
                return {
                    content: window.location.origin + '/' + val.file_url || '',
                    media_id : val.id || ''
                }
            })
        }
    },
    props: {
        images: {},
        size: {},
        pw: {},
        ph: {},
        defaultImage: {},
        value: {}
    },
    methods: {
        chooseImage(index) {
                this.$refs.choosefile.value = null;
                this.$refs.choosefile[index].click();
            },
        uploadImages(event, index) {
            this.meidas[index].media_id = ''
            const defaultSize = $(event.target).data('size');
            const input = event.target;
            if (input.files && input.files[0]) {
                const size = input.files[0].size / 2048 / 2048
                if (size < defaultSize) {
                    const reader = new FileReader();
                    reader.onload = (e) => {
                        this.meidas[index].content = e.target.result

                        this.$emit('input', this.meidas)
                    };
                    reader.readAsDataURL(input.files[0])
                } else {
                    $.dialog({
                        title: this.label + ' Size',
                        content: `${ this.label } size must be less than  ${ defaultSize }  MB`
                    });
                }
            }
        },
        removeImage(index){
            if (index !== undefined){
                this.$delete(this.meidas, index)
                this.$emit('input', this.meidas)
            }
        },
        addImage() {
            this.meidas.push({
                content: '',
                media_id: ''
            })
        }
    }
}

</script>