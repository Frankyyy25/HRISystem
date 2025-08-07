import React from "react";

function MessageInbox({
    className = "",
    items = [],
    onSelectMessage = () => {},
}) {
    const MessageItem = ({ data }) => {
        return (
            <div className="message-item" onClick={() => onSelectMessage(data)}>
                <div className="message-leftside">
                    <div className="message-icon-placeholder">
                        <img
                            src="/assets/icons/category_icon.png"
                            alt="category icon"
                            draggable="false"
                        />
                    </div>

                    <div className="message-item-content">
                        <p className="message-item-title">
                            {data
                                ? data.organization_id != null
                                    ? data.organization_name
                                    : data.full_name
                                : ""}
                        </p>
                        <div className="message-item-msg">
                            {data ? data.message_content : ""}
                        </div>
                    </div>
                </div>

                <div className="message-rightside">
                    <div className="message-time">
                        {data ? data.timestamp : ""}
                    </div>
                </div>
            </div>
        );
    };

    return (
        <div className={`message-inbox ${className}`}>
            <div className="message-list">
                {items.length > 0 &&
                    items.map((item, index) => (
                        <MessageItem key={index} data={item} />
                    ))}
            </div>
        </div>
    );
}

export default MessageInbox;
