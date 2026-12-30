import { computed } from "vue";
import { getUser } from "../../auth/auth";

export const currentBalance = computed(() => getUser.value?.balance ?? 0);