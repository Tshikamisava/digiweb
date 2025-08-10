import React from 'react';

const Logo = () => {
  return (
    <div className="mb-8">
      <div className="inline-flex items-center space-x-2 bg-white/10 backdrop-blur-sm rounded-full px-6 py-3 border border-white/20">
        <div className="w-8 h-8 bg-gradient-to-r from-blue-500 to-purple-600 rounded-lg flex items-center justify-center">
          <span className="text-white font-bold text-lg">D</span>
        </div>
        <span className="text-white font-semibold text-xl">Digi Inc</span>
      </div>
    </div>
  );
};

export default Logo;
