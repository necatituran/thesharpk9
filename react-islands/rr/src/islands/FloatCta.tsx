import React from "react";

type Props = {
  phone: string;
  wa: string;
};

export default function FloatCta({ phone = "2404154103", wa = "12404154103" }: Props) {
  // normalize
  const telHref = `tel:${phone}`;
  const waHref = `https://wa.me/${wa.replace(/\D/g, "")}`;

  return (
    <>
      <div className="float-cta" role="complementary" aria-label="Quick contact">
        <a className="fbtn fbtn-call" href={telHref} aria-label="Call The Sharp K9">
          <svg viewBox="0 0 24 24" aria-hidden="true">
            <path d="M6.6 10.8c1.4 2.7 3.9 5.2 6.6 6.6l2.2-2.2c.3-.3.8-.4 1.2-.2 1 .4 2 .6 3.1.6.7 0 1.3.6 1.3 1.3v3.4c0 .7-.6 1.3-1.3 1.3C10.8 21.6 2.4 13.2 2.4 2.7 2.4 2 3 .4 3.7.4h3.4c.7 0 1.3.6 1.3 1.3 0 1 .2 2.1.6 3.1.1.4 0 .9-.2 1.2L6.6 10.8z"/>
          </svg>
          <span>Call</span>
        </a>
        <a className="fbtn fbtn-wa" href={waHref} target="_blank" rel="noopener" aria-label="Chat on WhatsApp">
          <svg viewBox="0 0 24 24" aria-hidden="true">
            <path d="M20.5 3.5A11.9 11.9 0 0 0 12 0 12 12 0 0 0 0 12c0 2.1.6 4.1 1.7 5.9L0 24l6.3-1.6A12 12 0 1 0 20.5 3.5zM12 22a10 10 0 1 1 0-20 10 10 0 0 1 0 20zm5-6.9c-.2-.1-1.3-.7-1.5-.8-.2-.1-.4-.1-.6.1-.2.3-.7.8-.8.9-.1.1-.3.1-.6 0s-1.2-.5-2.3-1.5c-.8-.7-1.4-1.6-1.6-1.9-.2-.3 0-.4.1-.6.1-.1.3-.3.4-.4.1-.1.2-.3.3-.5.1-.2 0-.4 0-.5 0-.1-.6-1.5-.8-2s-.4-.5-.6-.5h-.5c-.2 0-.5.1-.7.3-.2.2-.9.9-.9 2.2s.9 2.6 1 2.8c.1.2 1.7 2.7 4 3.8.6.3 1 .5 1.4.6.6.2 1.1.2 1.5.1.4-.1 1.3-.5 1.5-1 .2-.5.2-.9.1-1 0-.2-.2-.3-.4-.4z"/>
          </svg>
          <span>WhatsApp</span>
        </a>
      </div>
    </>
  );
}