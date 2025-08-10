import React, { useState } from 'react';

const EmailCapture = () => {
  const [email, setEmail] = useState('');
  const [status, setStatus] = useState('');

  const handleSubmit = async (e) => {
    e.preventDefault();
    setStatus('sending');

    try {
      // This would typically make an API call to your Laravel backend
      const response = await fetch('/api/subscribe', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
        },
        body: JSON.stringify({ email })
      });

      if (response.ok) {
        setStatus('success');
        setEmail('');
      } else {
        setStatus('error');
      }
    } catch (error) {
      setStatus('error');
    }
  };

  return (
    <div className="max-w-md mx-auto">
      <form onSubmit={handleSubmit} className="space-y-4">
        <div className="relative">
          <input
            type="email"
            value={email}
            onChange={(e) => setEmail(e.target.value)}
            placeholder="Enter your email address"
            required
            className="w-full px-6 py-4 bg-white/10 backdrop-blur-sm border border-white/20 rounded-full text-white placeholder-white/60 focus:outline-none focus:ring-2 focus:ring-white/50 focus:border-transparent"
          />
          <button
            type="submit"
            disabled={status === 'sending'}
            className="absolute right-2 top-2 px-6 py-2 bg-gradient-to-r from-blue-500 to-purple-600 text-white font-semibold rounded-full hover:from-blue-600 hover:to-purple-700 transition-all duration-200 disabled:opacity-50 disabled:cursor-not-allowed"
          >
            {status === 'sending' ? 'Subscribing...' : 'Notify Me'}
          </button>
        </div>
        
        {status === 'success' && (
          <p className="text-green-400 text-sm text-center">
            ✅ You've been added to our launch list!
          </p>
        )}
        
        {status === 'error' && (
          <p className="text-red-400 text-sm text-center">
            ❌ Something went wrong. Please try again.
          </p>
        )}
      </form>
      
      <p className="text-white/60 text-sm text-center mt-4">
        Be the first to know when we launch. No spam, unsubscribe anytime.
      </p>
    </div>
  );
};

export default EmailCapture;
