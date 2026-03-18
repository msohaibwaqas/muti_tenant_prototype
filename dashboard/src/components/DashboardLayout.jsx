import React from 'react';
import {
    LayoutDashboard, Users, ShoppingCart,
    Package, Settings, LogOut, Search, Bell
} from 'lucide-react';

const SidebarItem = ({ icon: Icon, label, active = false }) => (
    <div className={`flex items-center space-x-3 px-4 py-3 rounded-xl cursor-pointer transition-all ${active ? 'bg-primary-600 text-white shadow-lg shadow-primary-900/40' : 'text-slate-400 hover:bg-slate-900 hover:text-slate-100'
        }`}>
        <Icon className="w-5 h-5" />
        <span className="font-medium text-sm">{label}</span>
    </div>
);

const DashboardLayout = ({ children }) => {
    return (
        <div className="flex h-screen bg-slate-950 font-sans">
            {/* Sidebar */}
            <aside className="w-64 border-r border-slate-900 p-6 flex flex-col">
                <div className="flex items-center space-x-3 mb-10 px-2">
                    <div className="w-8 h-8 bg-primary-600 rounded-lg" />
                    <h1 className="text-xl font-bold bg-gradient-to-r from-white to-slate-400 bg-clip-text text-transparent">Antigravity</h1>
                </div>

                <div className="space-y-2 flex-1">
                    <SidebarItem icon={LayoutDashboard} label="Overview" active />
                    <SidebarItem icon={Users} label="Departments" />
                    <SidebarItem icon={Package} label="Inventory" />
                    <SidebarItem icon={ShoppingCart} label="POS & Sales" />
                    <SidebarItem icon={Settings} label="Settings" />
                </div>

                <div className="mt-auto pt-6 border-t border-slate-900">
                    <SidebarItem icon={LogOut} label="Log Out" />
                </div>
            </aside>

            {/* Main Content */}
            <main className="flex-1 flex flex-col overflow-hidden">
                {/* Header */}
                <header className="h-20 border-b border-slate-900 flex items-center justify-between px-8 bg-slate-950/50 backdrop-blur-sm sticky top-0 z-20">
                    <div className="flex items-center space-x-4 bg-slate-900/50 border border-slate-800 px-4 py-2 rounded-xl w-96">
                        <Search className="w-4 h-4 text-slate-500" />
                        <input type="text" placeholder="Search..." className="bg-transparent border-none outline-none text-sm text-slate-300 w-full" />
                    </div>

                    <div className="flex items-center space-x-6">
                        <button className="relative p-2 text-slate-400 hover:text-slate-200 transition-colors">
                            <Bell className="w-5 h-5" />
                            <span className="absolute top-2 right-2 w-2 h-2 bg-rose-500 rounded-full border-2 border-slate-950" />
                        </button>
                        <div className="flex items-center space-x-3">
                            <div className="text-right hidden sm:block">
                                <p className="text-sm font-semibold text-slate-100">John Doe</p>
                                <p className="text-xs text-slate-500">Super Admin</p>
                            </div>
                            <div className="w-10 h-10 rounded-full bg-gradient-to-tr from-primary-600 to-indigo-600 border-2 border-slate-800" />
                        </div>
                    </div>
                </header>

                {/* Page Content */}
                <div className="flex-1 overflow-y-auto p-8 bg-slate-950">
                    {children}
                </div>
            </main>
        </div>
    );
};

export default DashboardLayout;
