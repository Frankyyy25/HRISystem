import React from "react";
import { TextField, InputAdornment } from "@mui/material";
import { Inertia } from "@inertiajs/inertia";

import Icon from "./Icon";

function SearchBar(props) {
    const [search, setSearch] = React.useState("");

    const onSubmit = () => {
        console.log(search);
        Inertia.visit(`/search/${search}`);
    };

    const searchBarStyle = {
        "& .MuiOutlinedInput-root": {
            borderRadius: "28px",
            border: "none",
            "& fieldset": {
                border: "none",
            },
            "&:hover fieldset": {
                border: "none",
            },
            "&.Mui-focused fieldset": {
                border: "none",
            },
        },
    };

    const searchBarProps = {
        endAdornment: (
            <InputAdornment position="end">
                <Icon
                    className="search-icon"
                    type="Search"
                    onClick={onSubmit}
                />
            </InputAdornment>
        ),
    };

    return (
        <div className="navbar-searchbar">
            <TextField
                variant="outlined"
                type="text"
                className="navbar-search-input"
                placeholder="Search"
                sx={searchBarStyle}
                InputProps={searchBarProps}
                value={search}
                onChange={(e) => setSearch(e.target.value)}
                onKeyDown={(e) => {
                    if (e.key === "Enter") {
                        onSubmit();
                    }
                }}
                autoComplete="off"
            />
        </div>
    );
}

export default SearchBar;
