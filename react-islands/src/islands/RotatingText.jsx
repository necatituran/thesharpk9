import React, { useEffect, useMemo, useState } from "react";

const DEFAULT_WORDS = ["Care", "Health", "Happiness"];
const ROTATION_INTERVAL = 3000;
const TRANSITION_DELAY = 300;

const RotatingText = ({ headlineStatic = "Pet", words = DEFAULT_WORDS }) => {
  const wordList = useMemo(() => {
    if (!Array.isArray(words) || words.length === 0) {
      return DEFAULT_WORDS;
    }
    return words;
  }, [words]);

  const [currentIndex, setCurrentIndex] = useState(0);
  const [isAnimating, setIsAnimating] = useState(false);
  const currentWord = wordList[currentIndex] || "";

  useEffect(() => {
    setCurrentIndex(0);
  }, [wordList]);

  useEffect(() => {
    if (wordList.length <= 1) {
      setIsAnimating(false);
      return undefined;
    }

    let timeoutId;
    const intervalId = setInterval(() => {
      setIsAnimating(true);
      timeoutId = setTimeout(() => {
        setCurrentIndex((prevIndex) => (prevIndex + 1) % wordList.length);
        setIsAnimating(false);
      }, TRANSITION_DELAY);
    }, ROTATION_INTERVAL);

    return () => {
      clearInterval(intervalId);
      if (timeoutId) {
        clearTimeout(timeoutId);
      }
    };
  }, [wordList]);

  return (
    <div className="rotating-text">
      <h1 className="headline">
        <span className="word-static">{headlineStatic}</span>
        <span className="rotating-words">
          <span className={`highlight ${isAnimating ? "is-animating" : ""}`}>{currentWord}</span>
        </span>
      </h1>
    </div>
  );
};

export default RotatingText;
