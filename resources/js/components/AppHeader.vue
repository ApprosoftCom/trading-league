<template>
	<div class="trading-league-row">
		<div class="trading-league-logo">
			<Link href="/trading-league"><img src="../../images/tots-black.png.webp" alt="Trading League Logo" /></Link>
		</div>
		<div class="trading-league-login-logout">
			<app-login-logout :isLoggedIN="isLoggedIN" :isAdminUser="isAdminUser"></app-login-logout>
		</div>
	</div>
</template>
<script>
import AppLoginLogout from "../components/AppLoginLogout.vue";
import { usePage, Link , router} from "@inertiajs/vue3";
import {computed} from "vue";

export default {
    components: {
		router,
        Link,
		AppLoginLogout
    },
	props: [
		'isLoggedIN',
		'isAdminUser',
	],	
	data(){
	},
	methods: {
	},
    name: "AppHeader",
    created() {
    },
}
</script>
