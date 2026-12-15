import { User } from "@/types";

export const useUserRole = (user: User) => {
    const role = user.role.toLowerCase();
    const hasAdminsAuthority = role === "admin";
    const canReadManagement = hasAdminsAuthority;

    return { hasAdminsAuthority, canReadManagement, user };
};
