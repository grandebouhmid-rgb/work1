import React from "react";

const ProcessingRequest = ({ isLoading, message }) => {
  if (!isLoading) {
    return null;
  }

  return (
    <div
      className="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/70 px-6"
      role="dialog"
      aria-live="polite"
      aria-busy="true"
    >
      <div className="w-full max-w-md rounded-2xl bg-white/10 p-8 text-center text-white shadow-xl backdrop-blur">
        <div className="mx-auto mb-4 h-12 w-12 animate-spin rounded-full border-4 border-white/30 border-t-white" />
        <p className="text-base font-medium">
          {message ?? "Verifying session, please wait..."}
        </p>
      </div>
    </div>
  );
};

export default ProcessingRequest;
