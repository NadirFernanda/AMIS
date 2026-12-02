import Alpine from 'alpinejs';
import {
    createIcons, ArrowLeft, ArrowRight, ArrowRightLeft, ArrowUpRight, AtSign, BookOpen,
    BriefcaseBusiness, Building2, ChartNoAxesCombined, Check, ChevronLeft, ChevronRight,
    CircleAlert, CircleCheck, CircleUserRound, Clock3, ExternalLink,
    Eye, EyeOff, FileText, FolderKanban, Handshake, Inbox,
    LayoutDashboard, LifeBuoy, LockKeyhole, LogOut, Mail, MapPin,
    Menu, MessageCircle, MessageSquareQuote, Plus, Reply, Search, Send, ShieldCheck,
    SquarePen, Star, Trash2, TriangleAlert, UserPlus, UserRound, UsersRound, Wrench, X,
} from 'lucide';

createIcons({
    icons: {
        ArrowLeft, ArrowRight, ArrowRightLeft, ArrowUpRight, AtSign, BookOpen,
        BriefcaseBusiness, Building2, ChartNoAxesCombined, Check, ChevronLeft, ChevronRight,
        CircleAlert, CircleCheck, CircleUserRound, Clock3, ExternalLink,
        Eye, EyeOff, FileText, FolderKanban, Handshake, Inbox,
        LayoutDashboard, LifeBuoy, LockKeyhole, LogOut, Mail, MapPin,
        Menu, MessageCircle, MessageSquareQuote, Plus, Reply, Search, Send, ShieldCheck,
        SquarePen, Star, Trash2, TriangleAlert, UserPlus, UserRound, UsersRound, Wrench, X,
    },
    attrs: { 'stroke-width': 1.8 },
});

window.Alpine = Alpine;
Alpine.start();
