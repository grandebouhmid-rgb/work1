import React from "react";
import { themeConfig } from "../theme/themeConfig";

const buildBackgroundStyle = (backgroundImageUrl) => {
  if (!backgroundImageUrl) {
    return undefined;
  }

  return {
    "--brand-background": `url("${backgroundImageUrl}")`
  };
};

const BackgroundWrapper = ({
  backgroundImageUrl = themeConfig.backgroundImageUrl,
  logoUrl = themeConfig.logoUrl,
  logoAlt = themeConfig.logoAlt,
  logoSlot,
  overlayClassName = "bg-black/40",
  children
}) => {
  const backgroundStyle = buildBackgroundStyle(backgroundImageUrl);

  return (
    <div className="relative min-h-screen text-slate-100">
      <div
        className="fixed inset-0 bg-brand bg-cover bg-center"
        style={backgroundStyle}
        aria-hidden="true"
      />
      <div
        className={`fixed inset-0 ${overlayClassName}`}
        aria-hidden="true"
      />
      <div className="relative z-10 min-h-screen flex flex-col">
        <div className="pt-8 flex justify-center">
          {logoSlot ? (
            logoSlot
          ) : logoUrl ? (
            <img
              src={logoUrl}
              alt={logoAlt}
              className="h-10 w-auto"
              loading="lazy"
            />
          ) : (
            <div
              className="h-10 w-40 rounded-md border border-white/40 bg-white/10"
              aria-label="Brand logo placeholder"
            />
          )}
        </div>
        <main className="flex-1 flex items-center justify-center px-6 py-10">
          {children}
        </main>
      </div>
    </div>
  );
};

export default BackgroundWrapper;
