import React from 'react';
import { motion } from 'framer-motion';
import { Lock, Mail, ArrowRight } from 'lucide-react';

const Login = () => {
    return (
        <div className="min-h-screen w-full flex items-center justify-center p-4 bg-slate-950 relative overflow-hidden">
            {/* Background Blobs */}
            <div className="absolute top-[-10%] left-[-10%] w-[40%] h-[40%] bg-primary-600/20 blur-[120px] rounded-full" />
            <div className="absolute bottom-[-10%] right-[-10%] w-[40%] h-[40%] bg-indigo-600/20 blur-[120px] rounded-full" />

            <motion.div
                initial={{ opacity: 0, y: 20 }}
                animate={{ opacity: 1, y: 0 }}
                transition={{ duration: 0.8 }}
                className="w-full max-w-md p-8 glass rounded-2xl relative z-10"
            >
                <div className="text-center mb-8">
                    <h2 className="text-3xl font-bold text-slate-100 mb-2">Welcome Back</h2>
                    <p className="text-slate-400">Access your SaaS Control Center</p>
                </div>

                <form className="space-y-6">
                    <div className="space-y-2">
                        <label className="text-sm font-medium text-slate-300 ml-1">Email or Username</label>
                        <div className="relative group">
                            <Mail className="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-slate-500 group-focus-within:text-primary-400 transition-colors" />
                            <input
                                type="text"
                                className="w-full bg-slate-900/50 border border-slate-800 text-white pl-11 pr-4 py-3 rounded-xl outline-none focus:border-primary-500/50 focus:ring-4 focus:ring-primary-500/10 transition-all"
                                placeholder="admin@business.com"
                            />
                        </div>
                    </div>

                    <div className="space-y-2">
                        <label className="text-sm font-medium text-slate-300 ml-1">Password</label>
                        <div className="relative group">
                            <Lock className="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-slate-500 group-focus-within:text-primary-400 transition-colors" />
                            <input
                                type="password"
                                className="w-full bg-slate-900/50 border border-slate-800 text-white pl-11 pr-4 py-3 rounded-xl outline-none focus:border-primary-500/50 focus:ring-4 focus:ring-primary-500/10 transition-all"
                                placeholder="••••••••"
                            />
                        </div>
                    </div>

                    <div className="flex items-center justify-between text-sm">
                        <label className="flex items-center space-x-2 text-slate-400 cursor-pointer">
                            <input type="checkbox" className="rounded border-slate-800 bg-slate-900 text-primary-500 focus:ring-primary-500/20" />
                            <span>Remember me</span>
                        </label>
                        <a href="#" className="text-primary-400 hover:text-primary-300 transition-colors">Forgot Password?</a>
                    </div>

                    <motion.button
                        whileHover={{ scale: 1.02 }}
                        whileTap={{ scale: 0.98 }}
                        className="w-full bg-primary-600 hover:bg-primary-500 text-white font-semibold py-3 rounded-xl flex items-center justify-center space-x-2 transition-all shadow-lg shadow-primary-900/20"
                    >
                        <span>Sign In</span>
                        <ArrowRight className="w-5 h-5" />
                    </motion.button>
                </form>

                <div className="mt-8 pt-6 border-t border-slate-800 text-center">
                    <p className="text-slate-500 text-sm">
                        Don't have an account? <a href="#" className="text-slate-300 hover:text-white transition-colors">Contact Administrator</a>
                    </p>
                </div>
            </motion.div>
        </div>
    );
};

export default Login;
