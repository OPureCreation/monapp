import React, { memo } from 'react'

// Libraries
import { Row } from 'react-bootstrap'
import { Link } from 'react-router-dom'
import { m } from "framer-motion"
import { PropTypes } from "prop-types";

// Data
import { InteractiveBannersData13 } from './InteractiveBannersData'

const InteractiveBanners13 = ({
    data = InteractiveBannersData13, // fallback si props.data est undefined
    grid,
    className,
    animation,
    animationDelay = 0.2,
    animationTransition,
    animationDuration
}) => {
    if (!data.length) return null; // ne rien rendre si data est vide

    return (
        <Row className={`${grid} ${className}`}>
            {data.map((item, i) => (
                <m.div
                    key={i}
                    className="text-center will-change-transform"
                    {...{
                        ...animation,
                        transition: {
                            delay: i * animationDelay,
                            ease: animationTransition,
                            duration: animationDuration
                        }
                    }}
                >
                    <div className="interactive-banners-style-13">
                        <Link aria-label="link" to="/shop/shop-wide" className="text-dark-golden-yellow-hover">
                            <img
                                className="block pb-[30px]"
                                src={item?.img}
                                alt={item?.title || ''}
                                data-no-retina=""
                            />
                            <span className="interactive-banners-text font-serif font-medium inline-block">
                                {item.title}
                            </span>
                            <i className={`${item?.icon} text-[40px] interactive-banners-icon align-middle ml-[10px]`}></i>
                        </Link>
                    </div>
                </m.div>
            ))}
        </Row>
    )
}

InteractiveBanners13.propTypes = {
    className: PropTypes.string,
    grid: PropTypes.string,
    animationDelay: PropTypes.number,
    animation: PropTypes.object,
    animationTransition: PropTypes.oneOfType([PropTypes.string, PropTypes.array]),
    animationDuration: PropTypes.number,
    data: PropTypes.arrayOf(
        PropTypes.exact({
            title: PropTypes.string,
            img: PropTypes.string,
            icon: PropTypes.string,
        })
    )
}

export default memo(InteractiveBanners13)