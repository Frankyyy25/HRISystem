import React, { useEffect } from "react";
import { Inertia } from "@inertiajs/inertia";

import {
    ResultWrapper,
    ResultItem,
    ResultContent,
} from "../../components/SearchResultLists";

import MainLayout from "../../Layouts/MainLayout";
import MainWrapper from "../../components/MainWrapper";

import { usePage } from "@inertiajs/inertia-react";
import { getOrganizationsLists } from "../../api/organizations_api";

function Index(props) {
    const { search_key } = usePage().props;
    const [data, setData] = React.useState([]);

    useEffect(() => {
        fetchOrganizations();
    }, [search_key]);

    const fetchOrganizations = async () => {
        if (!search_key) return;

        const objData = {
            search_key,
        };
        const response = await getOrganizationsLists(objData);

        if (response.status) {
            setData(response.data);
        }
    };

    const onResultClick = ({ id }) => {
        Inertia.visit(`/organization/profile/${id}`);
    };

    return (
        <MainLayout>
            <MainWrapper className="org-home-wrapper">
                <div className="admin-notif-content">
                    <ResultWrapper>
                        {data.map((item, index) => (
                            <ResultItem
                                key={index}
                                onResultClick={() => onResultClick(item)}
                            >
                                <ResultContent
                                    className="admin-notif-content"
                                    title={item.organization_name}
                                    msg={item.admin_name}
                                    img={item.organization_image}
                                />
                            </ResultItem>
                        ))}
                    </ResultWrapper>
                </div>
            </MainWrapper>
        </MainLayout>
    );
}

export default Index;
