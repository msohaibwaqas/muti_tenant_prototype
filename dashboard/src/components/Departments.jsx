import React from 'react';
import { Plus, Search, MoreVertical, Edit2, Trash2 } from 'lucide-react';

const DepartmentRow = ({ name, staffCount, head, status }) => (
    <tr className="border-b border-slate-900/50 hover:bg-slate-900/20 transition-colors group">
        <td className="py-4 px-2">
            <p className="text-slate-100 font-medium">{name}</p>
        </td>
        <td className="py-4 px-2 text-slate-400 text-sm">{head}</td>
        <td className="py-4 px-2">
            <span className="text-slate-400 bg-slate-900 border border-slate-800 px-3 py-1 rounded-lg text-xs font-semibold">
                {staffCount} Staff
            </span>
        </td>
        <td className="py-4 px-2">
            <span className={`px-2 py-1 rounded-full text-xs font-semibold ${status === 'Active' ? 'bg-emerald-500/10 text-emerald-500' : 'bg-slate-500/10 text-slate-500'
                }`}>
                {status}
            </span>
        </td>
        <td className="py-4 px-2 text-right">
            <button className="p-2 text-slate-500 hover:text-slate-200 transition-colors">
                <MoreVertical className="w-4 h-4" />
            </button>
        </td>
    </tr>
);

const Departments = () => {
    return (
        <div className="space-y-6">
            <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h1 className="text-2xl font-bold text-slate-100">HR Departments</h1>
                    <p className="text-slate-500 text-sm">Organize and manage your business units.</p>
                </div>
                <button className="bg-primary-600 hover:bg-primary-500 text-white px-5 py-2.5 rounded-xl text-sm font-semibold flex items-center justify-center space-x-2 transition-all shadow-lg shadow-primary-900/20">
                    <Plus className="w-4 h-4" />
                    <span>Add Department</span>
                </button>
            </div>

            <div className="glass rounded-2xl border border-slate-800 overflow-hidden">
                <div className="p-6 border-b border-slate-800 bg-slate-900/20 flex items-center justify-between">
                    <div className="relative w-72">
                        <Search className="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-500" />
                        <input
                            type="text"
                            placeholder="Filter departments..."
                            className="w-full bg-slate-950/50 border border-slate-800 pl-10 pr-4 py-2 rounded-lg text-sm text-slate-300 outline-none focus:border-primary-500/50 transition-all"
                        />
                    </div>
                </div>

                <div className="overflow-x-auto">
                    <table className="w-full text-left border-collapse px-6">
                        <thead>
                            <tr className="text-slate-500 text-xs font-semibold uppercase tracking-wider border-b border-slate-800 bg-slate-950/30">
                                <th className="py-4 px-6">Department Name</th>
                                <th className="py-4 px-2">Head of Dept</th>
                                <th className="py-4 px-2">Size</th>
                                <th className="py-4 px-2">Status</th>
                                <th className="py-4 px-2 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody className="px-6">
                            <DepartmentRow name="Engineering" staffCount={42} head="Dr. Isaac Newton" status="Active" />
                            <DepartmentRow name="Quality Assurance" staffCount={12} head="Marie Curie" status="Active" />
                            <DepartmentRow name="Product Design" staffCount={8} head="Leonardo da Vinci" status="Active" />
                            <DepartmentRow name="Marketing" staffCount={15} head="Nikola Tesla" status="Active" />
                            <DepartmentRow name="Sales" staffCount={24} head="Thomas Edison" status="Inactive" />
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    );
};

export default Departments;
