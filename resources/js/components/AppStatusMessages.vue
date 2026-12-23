<template>
	<div class="alert" :class="messageType" v-html="messageText"></div>
</template>
<script>
import { usePage, Link } from "@inertiajs/vue3";
import {computed} from "vue";

export default {
    components: {
        Link
    },
	props: [
		'messageType',
		'messageText'
	],
    name: "AppStatusMessages",
    setup() {
    }
}
</script>