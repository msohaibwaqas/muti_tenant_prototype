import React from 'react';
import { TrendingUp, Users, DollarSign, Package } from 'lucide-react';
import { motion } from 'framer-motion';

const StatCard = ({ icon: Icon, label, value, trend, trendValue }) => (
    <motion.div
        whileHover={{ y: -5 }}
        className="glass p-6 rounded-2xl border border-slate-800 flex flex-col"
    >
        <div className="flex items-center justify-between mb-4">
            <div className="p-3 bg-primary-600/10 rounded-xl">
                <Icon className="w-6 h-6 text-primary-500" />
            </div>
            <span className={`text-xs font-semibold px-2 py-1 rounded-full ${trend === 'up' ? 'bg-emerald-500/10 text-emerald-500' : 'bg-rose-500/10 text-rose-500'
                }`}>
                {trend === 'up' ? '+' : '-'}{trendValue}%
            </span>
        </div>
        <p className="text-slate-500 text-sm mb-1">{label}</p>
        <h3 className="text-2xl font-bold text-slate-100">{value}</h3>
    </motion.div>
);

const Overview = () => {
    return (
        <div className="space-y-8">
            <div className="flex items-center justify-between">
                <div>
                    <h1 className="text-2xl font-bold text-slate-100 italic">Dashboard Overview</h1>
                    <p className="text-slate-500 text-sm">Performance tracking across your business.</p>
                </div>
                <button className="bg-slate-900 border border-slate-800 text-slate-300 px-4 py-2 rounded-xl text-sm hover:bg-slate-800 transition-all font-medium">
                    Download Report
                </button>
            </div>

            <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <StatCard icon={DollarSign} label="Total Revenue" value="$45,231" trend="up" trendValue="12.5" />
                <StatCard icon={Users} label="Total HR Staff" value="124" trend="up" trendValue="3.2" />
                <StatCard icon={Package} label="Low Stock Items" value="12" trend="down" trendValue="8.1" />
                <StatCard icon={TrendingUp} label="Sales Growth" value="+24%" trend="up" trendValue="18.7" />
            </div>

            <div className="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <div className="lg:col-span-2 glass rounded-2xl border border-slate-800 p-8 h-80 flex items-center justify-center text-slate-500 italic">
                    Revenue Projection Graph [Recharts]
                </div>
                <div className="glass rounded-2xl border border-slate-800 p-8 h-80 flex items-center justify-center text-slate-500 italic">
                    Recent Audit Activity
                </div>
            </div>
        </div>
    );
};

export default Overview;
