import { Button } from '@/components/ui/button';
import { Card, CardContent } from '@/components/ui/card';
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select';
import { Link, router, usePage } from '@inertiajs/react';

const SitesIndex = () => {
    const { sites } = usePage().props;

    return (
        <div className="space-y-6 p-6">
            <div className="flex items-center justify-between">
                <h1 className="text-2xl font-semibold">WordPress Sites</h1>
                <Link href="/sites/create">
                    <Button>Add New Site</Button>
                </Link>
            </div>

            <div className="grid gap-4 md:grid-cols-2 lg:grid-cols-3">
                {sites.map((site) => (
                    <Card
                        key={site.id}
                        className="rounded-2xl border shadow-sm"
                    >
                        <CardContent className="space-y-2 p-4">
                            <h2 className="text-lg font-semibold">
                                {site.domain}
                            </h2>
                            <p className="text-sm text-gray-600">
                                Server: {site.server_ip}
                            </p>
                            <p className="text-sm font-medium">
                                Status: {site.status_label}
                            </p>

                            <div className="flex gap-2 pt-2">
                                <Select
                                    defaultValue={site.status}
                                    onValueChange={(value) =>
                                        router.post(`sites/${site.id}/control`, {
                                            action: value,
                                        })
                                    }
                                >
                                    <SelectTrigger className="rounded-xl">
                                        <SelectValue />
                                    </SelectTrigger>
                                    <SelectContent>
                                        <SelectItem value="0">
                                            Deploying
                                        </SelectItem>
                                        <SelectItem value="1">
                                            Running
                                        </SelectItem>
                                        <SelectItem value="2">
                                            Stopped
                                        </SelectItem>
                                        <SelectItem value="3">
                                            Failed
                                        </SelectItem>
                                    </SelectContent>
                                </Select>
                                <Button
                                    variant="destructive"
                                    onClick={() =>
                                        router.delete(
                                            `sites/destroy/${site.id}`,
                                        )
                                    }
                                >
                                    Delete
                                </Button>
                            </div>
                        </CardContent>
                    </Card>
                ))}
            </div>
        </div>
    );
};

export default SitesIndex;
