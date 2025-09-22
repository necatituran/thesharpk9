const SELECTOR = ".svc-media";

const ensureVideo = (container) => {
  const videoSrc = (container?.dataset?.video || "").trim();
  if (!videoSrc) return null;

  let video = container.querySelector("video");
  if (!video) {
    video = document.createElement("video");
    video.muted = true;
    video.loop = true;
    video.playsInline = true;
    video.preload = "metadata";

    const poster = container.dataset.poster;
    if (poster) {
      video.poster = poster;
    }

    const source = document.createElement("source");
    source.src = videoSrc;
    source.type = "video/mp4";
    video.appendChild(source);
    container.appendChild(video);
  }

  return video;
};

export default function ServiceHoverVideo() {
  if (ServiceHoverVideo.__mounted) return;
  ServiceHoverVideo.__mounted = true;

  try {
    const candidates = document.querySelectorAll(SELECTOR);
    const mediaNodes = Array.from(candidates || []);
    if (!mediaNodes.length) return;

    const videoCache = new Map();

    const onEnter = (event) => {
      const target = event?.currentTarget;
      if (!target) return;
      const cached = videoCache.get(target);
      const video = cached || ensureVideo(target);
      if (video) {
        videoCache.set(target, video);
        video.play?.().catch(() => {});
      }
    };

    const onLeave = (event) => {
      const target = event?.currentTarget;
      if (!target) return;
      const video = videoCache.get(target);
      if (video) {
        video.pause?.();
        if (typeof video.currentTime === "number") {
          video.currentTime = 0;
        }
      }
    };

    mediaNodes.forEach((node) => {
      if (!(node?.dataset?.video || "").trim()) return;
      node.addEventListener("mouseenter", onEnter, { passive: true });
      node.addEventListener("mouseleave", onLeave, { passive: true });
      node.addEventListener("focusin", onEnter, { passive: true });
      node.addEventListener("focusout", onLeave, { passive: true });
    });

    const handleVisibilityChange = () => {
      if (document.visibilityState !== "hidden") return;
      videoCache.forEach((video) => {
        video?.pause?.();
      });
    };

    document.addEventListener("visibilitychange", handleVisibilityChange);
  } catch (err) {
    console.warn("[ServiceHoverVideo] skipped:", err?.message || err);
  }
}
