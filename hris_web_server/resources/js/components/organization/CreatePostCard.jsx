import React, { useState } from "react";

import { TextField, Button } from "@mui/material";
import { styled } from "@mui/material/styles";

import Icon from "../Icon";

import MessageDialog from "../MessageDialog";

function CreatePostCard({ onPost = () => {} }) {
    const VisuallyHiddenInput = styled("input")({
        clip: "rect(0 0 0 0)",
        clipPath: "inset(50%)",
        height: 1,
        overflow: "hidden",
        position: "absolute",
        bottom: 0,
        left: 0,
        whiteSpace: "nowrap",
        width: 1,
    });

    const [event_title, setEventTitle] = useState("");
    const [event_description, setEventDescription] = useState("");
    const [image, setImage] = useState(null);
    const [imagePreview, setPreview] = useState(null);

    const onSubmit = () => {
        onPost({
            event_title,
            event_description,
            image,
        });

        setEventTitle("");
        setEventDescription("");
        setPreview(null);
        setImage(null);
    };

    const handleFileChange = (event) => {
        const file = event.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onloadend = () => {
                setPreview(reader.result);
            };
            reader.readAsDataURL(file);
            setImage(file);
        }
    };

    return (
        <div className="create-post-card">
            <div className="create-post-card-content">
                <div className="create-post-card-header">
                    <h1>create post</h1>
                </div>

                <div className="create-post-card-body">
                    <div className="input-text-area">
                        <div className="create-post-input title">
                            <TextField
                                variant="outlined"
                                className="auth-input"
                                placeholder="Title"
                                onChange={(event) =>
                                    setEventTitle(event.target.value)
                                }
                                value={event_title}
                            />
                        </div>

                        <Button
                            component="label"
                            role={undefined}
                            tabIndex={-1}
                            color="black"
                        >
                            {imagePreview ? (
                                <img
                                    src={imagePreview}
                                    alt="image preview"
                                    className="image-preview"
                                />
                            ) : (
                                <Icon type="ImageOutlined"></Icon>
                            )}
                            <VisuallyHiddenInput
                                type="file"
                                accept="image/*"
                                onChange={handleFileChange}
                            />
                        </Button>
                    </div>

                    <div className="input-text-area">
                        <div className="create-post-input definition">
                            <TextField
                                variant="outlined"
                                className="auth-input definition"
                                placeholder="Definition"
                                onChange={(event) =>
                                    setEventDescription(event.target.value)
                                }
                                value={event_description}
                            />
                        </div>

                        <div className="create-post-btn" onClick={onSubmit}>
                            <span>post</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    );
}

export default CreatePostCard;
