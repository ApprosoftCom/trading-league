<template>
	<div className="ajax-overlay" :class="additionalClasses" v-if="isShow" v-html="loaderText"></div>
</template>
<script>
import { usePage, Link } from "@inertiajs/vue3";
import {computed} from "vue";

export default {
    components: {
        Link
    },
	props: [
		'isShow',
		'loaderText',
		'additionalClasses'
	],
    name: "AppAjaxLoader",
    setup() {
    }
}
</script>