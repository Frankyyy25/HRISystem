import React from "react";

import emojis from "../../static/emojisLists";

function EmojisLists({ onSelectEmoji = () => {} }) {
    const onSelect = (emoji) => {
        onSelectEmoji(emoji);
    };

    return (
        <div className="emojis-container">
            <div className="emojis-lists">
                {emojis.map((emoji, index) => (
                    <span
                        className="emoji-icon"
                        key={index}
                        onClick={() => onSelect(emoji)}
                    >
                        {emoji}
                    </span>
                ))}
            </div>
        </div>
    );
}

export default EmojisLists;
