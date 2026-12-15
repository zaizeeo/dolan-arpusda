import { Badge } from "@/components/ui/badge";
import { getUserRoleLabel } from "@/lib/validations/user-management";
import { ShieldCheck, UserCog } from "lucide-react";

type UserRoleBadgeVariant = "default" | "secondary" | "outline";

interface UserRoleConfig {
    icon: typeof ShieldCheck;
    variant: UserRoleBadgeVariant;
}

const userRoleConfig: Record<string, UserRoleConfig> = {
    admin: { icon: ShieldCheck, variant: "secondary" },
};

interface Props {
    role: string;
    className?: string;
}

const UserRoleBadge = ({ role, className }: Props) => {
    const config = userRoleConfig[role] ?? { icon: UserCog, variant: "outline" as const };
    const Icon = config.icon;

    return (
        <Badge variant={config.variant} className={className}>
            <Icon />
            {getUserRoleLabel(role)}
        </Badge>
    );
};

export default UserRoleBadge;
