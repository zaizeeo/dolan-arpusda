export interface TimeStamps {
    created_at: Date;
    updated_at: Date;
}

export interface User extends TimeStamps {
    id: string;
    name: string;
    email: string;
    role: string;
    avatar: string;
}

export enum UserRole {
    ADMIN = "admin",
}

export const convertUserRoleTOEnum = (_role: string): UserRole => {
    return UserRole.ADMIN;
};
