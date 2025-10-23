// Imports from WordPress libraries
import {
    useBlockProps,
} from "@wordpress/block-editor";

interface EditProps {
  attributes: {
      title: string;
  }
  setAttributes: (attributes: Partial<EditProps["attributes"]>) => void;
  blockProps: string[];
}

// A more indepth example of an EditProps interface with more attributes in block.json
// interface EditProps {
//     attributes: {
//         width: "content-size" | "full-grid";
//         headingLevel: 2 | 3 | 4 | 5 | 6;
//         heading: string;
//         searchTargetUrl: string;
//         searchGetParameter: string;
//     },
//     setAttributes: (attributes: Partial<EditProps["attributes"]>) => void;
//     blockProps: string[];
// }

export default function Edit({attributes, setAttributes}: EditProps) {
    const {title} = attributes;
    const props = useBlockProps();

    return (
        <div {...props}>
            <h2>Hello {title} World!</h2>
        </div>
    );
}